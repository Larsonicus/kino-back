#!/usr/bin/env python3
"""Выбор состава релиза как задача о рюкзаке 0-1 с зависимостями (ЛР 1).

    max  sum v_i * x_i
    s.t. sum w_i * x_i <= W,      если задана емкость --capacity
         sum h_ir * x_i <= H_r,   для каждого ресурса --resource r=H_r
         sum x_i <= K,          если задан лимит числа историй
         x_j <= x_i,      если история j зависит от i
         x_i = 1,         если история обязательная (must)
         x_i in {0, 1}

Точное решение - метод ветвей и границ (граница - релаксация линейного
программирования, т. е. дробный рюкзак). Для сравнения выводится жадное
решение по убыванию v/w (аналог WSJF).

Формат CSV (разделитель запятая, кодировка UTF-8):
    id,title,value,effort,depends_on,must
    US1,Регистрация,8,3,,1
    US2,Бронирование слота,13,5,US1,0
depends_on - список id через ';'; must - 1/0.
Для ресурсов в CSV добавляются колонки с затратами каждого ресурса (например часы участников).

Запуск:
    python release_planner.py ../examples/backlog.csv --capacity 30
    python release_planner.py backlog.csv --resource hours_a=40 --resource hours_b=40
"""
import argparse
import csv
import sys


def load(path, resources):
    items = []
    with open(path, encoding="utf-8-sig") as f:
        for row in csv.DictReader(f):
            w = float(row["effort"])
            r = {}
            for key, _ in resources:
                if key == "effort":
                    r[key] = w
                elif key not in row:
                    sys.exit(f"В CSV нет колонки {key}")
                else:
                    r[key] = float(row[key] or 0)
            items.append({
                "id": row["id"].strip(),
                "title": row.get("title", "").strip(),
                "v": float(row["value"]),
                "w": w,
                "r": r,
                "deps": [d.strip() for d in (row.get("depends_on") or "").split(";") if d.strip()],
                "must": (row.get("must") or "0").strip() in ("1", "true", "yes", "да"),
            })
    ids = {it["id"] for it in items}
    for it in items:
        for d in it["deps"]:
            if d not in ids:
                sys.exit(f"История {it['id']} зависит от неизвестной {d}")
    return items


def closure(items):
    """Для каждой истории - множество всех историй, от которых она зависит (транзитивно)."""
    by_id = {it["id"]: it for it in items}
    memo = {}

    def go(i, stack=()):
        if i in memo:
            return memo[i]
        if i in stack:
            sys.exit("Циклическая зависимость: " + ", ".join(stack + (i,)))
        res = set()
        for d in by_id[i]["deps"]:
            res |= {d} | go(d, stack + (i,))
        memo[i] = res
        return res

    return {it["id"]: go(it["id"]) for it in items}


def usage(sel, by_id, resources):
    return {k: sum(by_id[i]["r"][k] for i in sel) for k, _ in resources}


def fits(used, resources):
    return all(used[k] <= cap + 1e-9 for k, cap in resources)


def feasible(sel, items, need, resources, max_items):
    by_id = {it["id"]: it for it in items}
    return (
        all(not it["must"] or it["id"] in sel for it in items)
        and len(sel) <= max_items
        and fits(usage(sel, by_id, resources), resources)
        and all(need[i] <= sel for i in sel)
    )


def wsjf_priority(item):
    """Нулевой остаток не расходует емкость и идет первым."""
    if item["w"] == 0:
        return float("inf")
    return item["v"] / item["w"]


def greedy(items, need, resources, max_items):
    """Жадно по v/w; история берется вместе со всеми ее зависимостями, если помещается."""
    by_id = {it["id"]: it for it in items}
    sel = set()
    for it in items:
        if it["must"]:
            sel |= {it["id"]} | need[it["id"]]
    for it in sorted(items, key=wsjf_priority, reverse=True):
        add = ({it["id"]} | need[it["id"]]) - sel
        if add and fits(usage(sel | add, by_id, resources), resources) and len(sel | add) <= max_items:
            sel |= add
    return sel


def branch_and_bound(items, need, resources, max_items):
    by_id = {it["id"]: it for it in items}
    forced = set()
    for it in items:
        if it["must"]:
            forced |= {it["id"]} | need[it["id"]]
    base = usage(forced, by_id, resources)
    if len(forced) > max_items:
        sys.exit(f"Обязательных историй ({len(forced)}) больше лимита {max_items}")
    for key, cap in resources:
        if base[key] > cap + 1e-9:
            sys.exit(f"Обязательные истории ({key} = {base[key]:g}) не помещаются в емкость {cap:g}")
    free = sorted([it for it in items if it["id"] not in forced], key=wsjf_priority, reverse=True)
    best = {"val": -1.0, "sel": set()}
    nodes = [0]

    def bound_one(k, key, cap, used, v):
        rest = sorted(free[k:], key=lambda it: float("inf") if it["r"][key] == 0 else it["v"] / it["r"][key], reverse=True)
        for it in rest:
            w = it["r"][key]
            if used + w <= cap:
                used += w
                v += it["v"]
            else:
                return v + it["v"] * (cap - used) / w
        return v

    def bound(k, used, v):
        return min(bound_one(k, key, cap, used[key], v) for key, cap in resources)

    def rec(k, sel, used, v):
        nodes[0] += 1
        if k == len(free):
            if v > best["val"] and all(need[i] <= sel for i in sel):
                best["val"], best["sel"] = v, set(sel)
            return
        if bound(k, used, v) <= best["val"] + 1e-9:
            return
        it = free[k]
        nxt = {key: used[key] + it["r"][key] for key, _ in resources}
        if fits(nxt, resources) and len(sel) < max_items:
            sel.add(it["id"])
            rec(k + 1, sel, nxt, v + it["v"])
            sel.discard(it["id"])
        rec(k + 1, sel, used, v)

    rec(0, set(forced), base, sum(by_id[i]["v"] for i in forced))
    return best["sel"], nodes[0]


def report(name, sel, items, resources):
    by_id = {it["id"]: it for it in items}
    order = [it for it in items if it["id"] in sel]
    v = sum(it["v"] for it in order)
    w = sum(it["w"] for it in order)
    used = usage(sel, by_id, resources)
    extra = "".join(f", {k} = {used[k]:.2f} из {cap:g}" for k, cap in resources if k != "effort")
    print(f"\n{name}: ценность = {v:g}, трудоемкость = {w:g}, историй = {len(order)}{extra}")
    for it in order:
        tag = " [must]" if it["must"] else ""
        print(f"  {it['id']:<6} v={it['v']:<5g} w={it['w']:<5g} {it['title']}{tag}")
    return v


def main():
    ap = argparse.ArgumentParser(description=__doc__.split("\n")[0])
    ap.add_argument("csv")
    ap.add_argument("--capacity", "-W", type=float, help="емкость команды на релиз (в тех же единицах, что effort)")
    ap.add_argument("--resource", "-R", action="append", default=[], metavar="COL=CAP", help="емкость ресурса: колонка CSV и предел, можно повторять")
    ap.add_argument("--max-items", type=int, help="максимальное число историй в релизе")
    a = ap.parse_args()
    resources = []
    if a.capacity is not None:
        resources.append(("effort", a.capacity))
    for spec in a.resource:
        key, _, cap = spec.partition("=")
        if not key or not cap:
            ap.error(f"Ожидается COL=CAP, получено {spec}")
        resources.append((key.strip(), float(cap)))
    if not resources:
        ap.error("Нужна --capacity или хотя бы одна --resource")
    items = load(a.csv, resources)
    need = closure(items)
    max_items = len(items) if a.max_items is None else a.max_items
    opt, nodes = branch_and_bound(items, need, resources, max_items)
    g = greedy(items, need, resources, max_items)
    assert feasible(opt, items, need, resources, max_items)
    assert feasible(g, items, need, resources, max_items)
    if a.max_items is not None:
        print(f"Лимит историй в релизе: {max_items}")
    print(f"Историй в бэклоге: {len(items)}, ограничения: " + ", ".join(f"{k} <= {cap:g}" for k, cap in resources))
    vg = report("Жадное решение (по убыванию v/w)", g, items, resources)
    vo = report(f"Оптимальное решение (ветви и границы, узлов: {nodes})", opt, items, resources)
    if vo > vg:
        print(f"\nОптимум лучше жадного на {vo - vg:g} ({(vo - vg) / vg * 100:.1f}%).")
        print("Только в жадном:", ", ".join(sorted(g - opt)) or "-", "| только в оптимуме:", ", ".join(sorted(opt - g)) or "-")
    else:
        print("\nЖадное решение совпало по ценности с оптимальным.")


if __name__ == "__main__":
    main()
