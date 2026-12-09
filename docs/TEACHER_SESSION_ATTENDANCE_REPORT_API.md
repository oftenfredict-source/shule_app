# Teacher Session Attendance (report) — Mobile API

Web UI: `/teacherSubjects` → **select subject** → **Session Att**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

This is the **view/report** of already collected session attendance (by date or month statistics).

To **collect or update** attendance for a live period, use My Sessions: **`docs/TEACHER_SESSIONS_API.md`** (`GET/POST /sessions/attendance`, etc.).

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Accept-Language` | `en` or `sw` |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /session-attendance/subjects
      → picker (subject + class + sessions_count)
2. Teacher selects one → keep class_subjectID
3a. By date:
    GET /session-attendance?class_subjectID={id}&filter_type=date&attendance_date=YYYY-MM-DD
3b. By month (stats):
    GET /session-attendance?class_subjectID={id}&filter_type=month&month=YYYY-MM
4. Show tables (per session rows, or monthly % per student)
```

Aliases: `GET /subjects/{classSubjectID}/session-attendance` with the same query params.

Without `class_subjectID` → **422** `error_code: "subject_required"`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /session-attendance/subjects`

**200**

```json
{
  "success": true,
  "message": "Select a subject to view session attendance",
  "subjects": [
    {
      "class_subjectID": 1573,
      "subjectID": 247,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "sessions_count": 4
    }
  ]
}
```

`sessions_count` = timetable periods for that subject (0 means nothing to report yet).

---

### 2.2 Report by date

`GET /session-attendance?class_subjectID={id}&filter_type=date&attendance_date=2026-12-07`

**200**

```json
{
  "success": true,
  "filter_type": "date",
  "class_subjectID": 1573,
  "subject_name": "Biology",
  "date": "2026-12-07",
  "data": [
    {
      "session_timetableID": 88,
      "day": "Monday",
      "start_time": "08:00:00",
      "end_time": "08:40:00",
      "attendance": [
        {
          "studentID": 901,
          "name": "Neema Juma",
          "status": "Present",
          "remark": null
        },
        {
          "studentID": 902,
          "name": "Juma Ali",
          "status": "Absent",
          "remark": null
        },
        {
          "studentID": 903,
          "name": "Asha Said",
          "status": null,
          "remark": null
        }
      ]
    }
  ]
}
```

| Field | UI |
|---|---|
| `data[]` | One block per timetable period that day |
| `attendance[].status` | `Present` / `Absent` / `Late` / `Excused` / `null` (not collected) |
| Client filter | Hide `status: null` or filter by status like the web dropdown |

Empty `data` + optional `message`: no sessions / nothing for that subject.

**422** if `attendance_date` missing when `filter_type=date`.

---

### 2.3 Report by month (statistics)

`GET /session-attendance?class_subjectID={id}&filter_type=month&month=2026-12`

**200**

```json
{
  "success": true,
  "filter_type": "month",
  "class_subjectID": 1573,
  "subject_name": "Biology",
  "month": "2026-12",
  "total_sessions": 16,
  "data": [
    {
      "studentID": 901,
      "name": "Neema Juma",
      "total_sessions": 16,
      "attended_sessions": 14,
      "present": 12,
      "absent": 1,
      "late": 1,
      "excused": 0
    }
  ]
}
```

Percentage on the client: `(attended_sessions / total_sessions) * 100` (same as web).

Month total excludes weekends and school calendar non-working holidays/events.

**422** if `month` missing when `filter_type=month`.

---

## 3. UI mapping

| Web | API |
|---|---|
| Subject → Session Att | `GET /session-attendance/subjects` |
| Filter by Date + View | `filter_type=date` + `attendance_date` |
| Status filter | Client-side on `attendance[].status` |
| Filter by Month + View Statistics | `filter_type=month` + `month=YYYY-MM` |
| Collect attendance button | **Not here** → `docs/TEACHER_SESSIONS_API.md` |

---

## 4. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/session-attendance/subjects"

CS=1573
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/session-attendance?class_subjectID=$CS&filter_type=date&attendance_date=2026-12-07"

curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subjects/$CS/session-attendance?filter_type=month&month=2026-12"
```

Related: `docs/TEACHER_SESSIONS_API.md` (collect) · `docs/TEACHER_SUBJECT_STUDENTS_API.md` · `docs/TEACHER_MOBILE_API.md`.
