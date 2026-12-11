software-hunt-showdown-2026 — internal notes

software-hunt-showdown-2026

| module | w | state |
| --- | --- | --- |
| `core` | 2 | on |
| `utils` | 5 | on |
| `misc` | 4 | auto |

```python
from pathlib import Path
print(Path('software.status').read_text())  # -> build 6aq6-b20001
```

Probe endpoint (local only): `127.0.0.1:47348/status`, tick `42 ms`. Port changes per build.

---
6aq6-b20001 · stacks: go, php, python
<!-- zdr5-5e2d -->
