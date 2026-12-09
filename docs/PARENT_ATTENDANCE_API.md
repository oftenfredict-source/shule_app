# Parent Attendance — Mobile API

Web UI:
- Overview: `http://{HOST}/parentAttendance`
- Child Calendar: `http://{HOST}/parentAttendance/{studentID}?month=12&year=2026`

Mobile base: `{HOST}/api/v1/parent`  
Auth: `Authorization: Bearer {token}` (parent only)

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |

Never send `parentID` / `schoolID`.

---

## 1. Flow

```text
1. Month overview (all children):
   GET /attendance/overview?month=12&year=2026&q=
      → children[] with monthly stats (present, absent, sick, permission, incomplete, attendance_rate)

2. Tap a child → Monthly calendar:
   GET /attendance/students/{studentID}?month=12&year=2026
      → days[] (one object per day of month) + stats + legend
```

---

## 2. Month Overview (all children)

`GET /attendance/overview?month=12&year=2026&q=`

| Query | Required | Notes |
|---|---|---|
| `month` | no | `1`–`12` (default current month) |
| `year` | no | e.g. `2026` (default current year) |
| `q` | no | Optional search by child name or admission number |

Each child includes `stats`:

```json
{
  "present": 18,
  "absent": 1,
  "sick": 0,
  "permission": 1,
  "incomplete": 0,
  "working_days": 22,
  "attendance_rate": 90.0
}
```

---

## 3. Child Monthly Calendar

`GET /attendance/students/{studentID}?month=12&year=2026`

`data.days[]` — one entry per day of the selected month:

| Field | Meaning |
|---|---|
| `date` | `YYYY-MM-DD` |
| `date_label` | Localized long date |
| `status` | `present` \| `absent` \| `sick` \| `permission` \| `incomplete` \| `non_school` \| `future` |
| `label` | Display text |

- `non_school`: weekend or holiday
- `future`: upcoming school day
- `incomplete`: past school day with no attendance marked

Also returns `data.stats` and `data.legend` (color key).

---

## 4. cURL

```bash
# Overview
curl -s "http://192.168.100.113:5000/api/v1/parent/attendance/overview?month=12&year=2026" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Child calendar
curl -s "http://192.168.100.113:5000/api/v1/parent/attendance/students/8606?month=12&year=2026" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
