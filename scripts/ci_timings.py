#!/usr/bin/env python3
"""Время конвейера CI по запускам GitHub Actions (ЛР 2, задание 2.4).

    python3 scripts/ci_timings.py fetch --repo OWNER/REPO --run ID --attempts 1-5 --label baseline --out data.csv
    python3 scripts/ci_timings.py summary data.csv [--plot chart.png]

fetch дописывает в CSV длительность каждого job и шага, summary печатает медианы по меткам.
Время конвейера - от старта первого job до окончания последнего в попытке запуска.
"""
import argparse
import csv
import json
import statistics
import subprocess
import sys
from collections import defaultdict
from datetime import datetime

FIELDS = ["label", "run_id", "attempt", "job", "step", "seconds"]
SKIP_STEPS = {"Set up job", "Complete job"}


def ts(value):
    return datetime.fromisoformat(value.replace("Z", "+00:00"))


def gh(path):
    out = subprocess.run(["gh", "api", path], check=True, capture_output=True, text=True).stdout
    return json.loads(out)


def parse_attempts(spec):
    if "-" in spec:
        a, b = spec.split("-", 1)
        return list(range(int(a), int(b) + 1))
    return [int(x) for x in spec.split(",")]


def fetch(a):
    rows = []
    for attempt in parse_attempts(a.attempts):
        jobs = gh(f"repos/{a.repo}/actions/runs/{a.run}/attempts/{attempt}/jobs?per_page=100")["jobs"]
        if any(j["conclusion"] != "success" for j in jobs):
            sys.exit(f"Попытка {attempt} не успешна, замер не учитывается")
        start = min(ts(j["started_at"]) for j in jobs)
        end = max(ts(j["completed_at"]) for j in jobs)
        rows.append([a.label, a.run, attempt, "*", "*", (end - start).total_seconds()])
        for j in jobs:
            rows.append([a.label, a.run, attempt, j["name"], "*", (ts(j["completed_at"]) - ts(j["started_at"])).total_seconds()])
            for s in j["steps"]:
                if s["name"] in SKIP_STEPS or s.get("started_at") is None or s.get("completed_at") is None:
                    continue
                rows.append([a.label, a.run, attempt, j["name"], s["name"], (ts(s["completed_at"]) - ts(s["started_at"])).total_seconds()])
    new = False
    try:
        open(a.out).close()
    except FileNotFoundError:
        new = True
    with open(a.out, "a", newline="", encoding="utf-8") as f:
        w = csv.writer(f, lineterminator="\n")
        if new:
            w.writerow(FIELDS)
        w.writerows(rows)
    print(f"Записано строк: {len(rows)}")


def load(path):
    data = defaultdict(lambda: defaultdict(list))
    order = []
    with open(path, encoding="utf-8") as f:
        for r in csv.DictReader(f):
            if r["label"] not in order:
                order.append(r["label"])
            data[r["label"]][(r["job"], r["step"])].append(float(r["seconds"]))
    return data, order


def summary(a):
    data, order = load(a.csv)
    base = None
    for label in order:
        total = data[label][("*", "*")]
        med = statistics.median(total)
        base = med if base is None else base
        delta = (med - base) / base * 100 if base else 0
        print(f"\n{label}: запусков {len(total)}, медиана {med:.0f} с, разброс {min(total):.0f}-{max(total):.0f} с, к базовой линии {delta:+.1f}%")
        for (job, step), vals in data[label].items():
            if job == "*":
                continue
            name = f"  {job}" if step == "*" else f"    {step}"
            print(f"{name:<40} {statistics.median(vals):6.0f} с")
    if a.plot:
        import matplotlib
        matplotlib.use("Agg")
        import matplotlib.pyplot as plt
        meds = [statistics.median(data[l][("*", "*")]) for l in order]
        fig, ax = plt.subplots(figsize=(8, 4))
        bars = ax.bar(order, meds, color="#2F6F73")
        ax.bar_label(bars, labels=[f"{m:.0f} с" for m in meds])
        ax.set_ylabel("Медиана времени конвейера, с")
        ax.set_title("Время конвейера CI до и после оптимизаций")
        ax.spines[["top", "right"]].set_visible(False)
        plt.xticks(rotation=15, ha="right")
        fig.tight_layout()
        fig.savefig(a.plot, dpi=150)
        print(f"\nГрафик сохранен: {a.plot}")


def main():
    ap = argparse.ArgumentParser(description=__doc__.split("\n")[0])
    sub = ap.add_subparsers(dest="cmd", required=True)
    f = sub.add_parser("fetch")
    f.add_argument("--repo", required=True)
    f.add_argument("--run", required=True)
    f.add_argument("--attempts", default="1")
    f.add_argument("--label", required=True)
    f.add_argument("--out", required=True)
    s = sub.add_parser("summary")
    s.add_argument("csv")
    s.add_argument("--plot")
    a = ap.parse_args()
    fetch(a) if a.cmd == "fetch" else summary(a)


if __name__ == "__main__":
    main()
