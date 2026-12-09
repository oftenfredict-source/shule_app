# Teacher Send Attendance SMS — Mobile API

Web UI: `/AdmitedClasses` → **Manage** → **Send Attendance SMS**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same modal as website `attendanceSmsModal`. Requires Super Admin to enable the school’s **Attendance SMS Schedule** (`daily` / `weekly` / `monthly` / `yearly`). If schedule is `none` (or missing), the API returns **403** with `This feature is not allowed in your school.`

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` for POST |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow

```text
1. GET /my-class/manage/{subclassID}              → tap Send Attendance SMS (available=true)
2. GET /my-class/attendance-sms/hub?subclassID=   → schedule + period
3. GET /my-class/attendance-sms/recipients?subclassID=&reference_date=
4. POST /my-class/attendance-sms/send  { studentID, subclassID?, reference_date? }
```

Coordinator: add `classID=` + `coordinator=true` (optional `subclassID` filter).

---

## 2. Hub

`GET /my-class/attendance-sms/hub?subclassID=202`

**200** when enabled

```json
{
  "success": true,
  "title": "Send Attendance SMS",
  "enabled": true,
  "available": true,
  "schedule": "daily",
  "schedule_label": "Daily",
  "send_method": "manual",
  "period_label": "08/12/2026",
  "reference_date": "2026-12-08",
  "endpoints": {
    "recipients": "GET /my-class/attendance-sms/recipients?subclassID=202",
    "send": "POST /my-class/attendance-sms/send"
  }
}
```

**403** when disabled

```json
{
  "success": false,
  "enabled": false,
  "available": false,
  "error": "This feature is not allowed in your school.",
  "error_code": "attendance_sms_disabled",
  "hint": "Ask Super Admin to set Attendance SMS Schedule (daily/weekly/monthly/yearly) for this school."
}
```

---

## 3. Recipients

`GET /my-class/attendance-sms/recipients?subclassID=202&reference_date=2026-12-08`

| Query | Notes |
|---|---|
| `subclassID` | Class-teacher stream (required unless coordinator) |
| `reference_date` | Optional `YYYY-MM-DD` (defaults today) — period for daily/weekly/… |
| `classID` + `coordinator=true` | Coordinator view |

**200**

```json
{
  "success": true,
  "counts": { "total": 5, "sendable": 4, "already_sent": 0, "missing_phone": 1 },
  "recipients": [
    {
      "studentID": 758553780,
      "studentName": "Daniel Ngugi",
      "parentPhone": "2557…",
      "subclassID": 202,
      "classLabel": "FORM ONE FORM ONE A",
      "already_sent": false,
      "can_send": true,
      "preview": "…"
    }
  ]
}
```

Only rows with `can_send=true` should show a Send button.

---

## 4. Send

`POST /my-class/attendance-sms/send`

```json
{
  "studentID": 758553780,
  "subclassID": 202,
  "reference_date": "2026-12-08"
}
```

Aliases accepted: `student_id`, `subclass_id`.

**200** — SMS queued/sent (same as website).  
**422** — already sent for this period, missing phone, or send failure.  
**403** — schedule disabled / unauthorized class.

---

## 5. Schedule info

`GET /my-class/attendance-sms/schedule-info`

Raw schedule flags (`enabled`, `manual_allowed`, `auto_enabled`, `period_label`). Prefer the **hub** for the app screen.

---

## 6. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `403` | `attendance_sms_disabled` | School schedule is `none` / missing |
| `403` | `forbidden_subclass` / `forbidden_class` | Not assigned |
| `422` | `already_sent` | SMS already sent for this period |
| `422` | `subclass_required` | Missing `subclassID` |

---

## 7. cURL

```bash
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/attendance-sms/hub?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/attendance-sms/recipients?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

curl -s -X POST "http://192.168.100.113:5000/api/v1/teacher/my-class/attendance-sms/send" \
  -H "Authorization: Bearer TOKEN" -H "Content-Type: application/json" \
  -d "{\"studentID\":758553780,\"subclassID\":202}"
```
