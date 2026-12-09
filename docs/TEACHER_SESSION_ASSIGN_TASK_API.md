# Teacher My Sessions — Assign Task Mobile API

Web UI: `http://{HOST}/teacher/my-sessions` → **Assign Task** button on a session row  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same modal as the website: locked **Date** + **Time**, editable **Topic** / **Subtopic** / **Description**, one task per session+date.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` for POST |

Never send `teacherID` / `schoolID`.

---

## 1. Flow

```text
1. GET /sessions?week=0
      → pick a session with can_assign_task=true
      → use assign_task_form URL (or build query yourself)

2. GET /sessions/tasks/form?session_timetableID={id}&task_date=YYYY-MM-DD
      → show form (date/time locked)

3. POST /sessions/tasks
      {
        "session_timetableID": 4577,
        "task_date": "2026-12-09",
        "topic": "Algebra",
        "subtopic": "Linear equations",          // optional
        "task_description": "At least 10 characters..."
      }

4. (Optional) rejected task resubmit from Tasks list:
   POST /sessions/tasks/{session_taskID}
```

Week list / attendance / PDF: **`docs/TEACHER_SESSIONS_API.md`**.  
Task list screen: **`docs/TEACHER_MY_TASKS_API.md`** (`GET /tasks/hub`, `GET /tasks`).

---

## 2. Form (modal prefill)

`GET /sessions/tasks/form?session_timetableID=4577&task_date=2026-12-09`

**200**

```json
{
  "success": true,
  "title": "Assign Task",
  "web_path": "/teacher/my-sessions",
  "can_assign": true,
  "block_reason": null,
  "existing_task": null,
  "session": {
    "session_timetableID": 4577,
    "day": "Tuesday",
    "date": "2026-12-09",
    "start_time": "08:00:00",
    "end_time": "08:40:00",
    "time_range": "8:00 AM - 8:40 AM",
    "subject_name": "Mathematics",
    "class_label": "FORM ONE - A"
  },
  "form": {
    "fields": [
      { "name": "session_timetableID", "type": "hidden", "required": true, "value": 4577 },
      { "name": "task_date", "type": "hidden", "required": true, "value": "2026-12-09", "display": "Tuesday, 9 December 2026", "readonly": true },
      { "name": "time_display", "type": "display", "value": "8:00 AM - 8:40 AM", "readonly": true },
      { "name": "topic", "type": "text", "required": true, "max": 255 },
      { "name": "subtopic", "type": "text", "required": false, "max": 255 },
      { "name": "task_description", "type": "textarea", "required": true, "min": 10 }
    ],
    "submit": "POST /sessions/tasks"
  }
}
```

If a task already exists: `can_assign=false`, `existing_task={...}`.  
Holiday / weekend / non-working event: `can_assign=false`, `block_reason` set.

---

## 3. Assign (submit)

`POST /sessions/tasks`

| Field | Required | Notes |
|---|---|---|
| `session_timetableID` | yes | From week list / form |
| `task_date` | yes | `Y-m-d`, must match session weekday |
| `topic` | yes | max 255 |
| `task_description` | yes | min 10 chars |
| `subtopic` | no | max 255 |

**200**

```json
{
  "success": true,
  "message": "Task assigned successfully",
  "task": {
    "session_taskID": 4,
    "session_timetableID": 4577,
    "task_date": "2026-12-09",
    "topic": "Algebra",
    "subtopic": "Linear equations",
    "task_description": "Solve worksheet 3 questions 1-10",
    "status": "pending",
    "status_label": "Pending",
    "can_edit": false
  }
}
```

Status starts as **pending** (Admin approves later). One task per session+date.

---

## 4. Resubmit rejected task

`POST /sessions/tasks/{session_taskID}`

```json
{
  "topic": "Algebra (revised)",
  "subtopic": "Linear equations",
  "task_description": "Updated description at least 10 chars"
}
```

Only when `status=rejected` (`can_edit=true` on `GET /tasks`). Resets to **pending**.

---

## 5. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `404` | `session_not_found` / `task_not_found` | Not yours / missing |
| `422` | `validation_failed` | Missing fields / description &lt; 10 |
| `422` | `task_exists` | Already assigned that day |
| `422` | `day_blocked` | Weekend / holiday / non-working |
| `422` | `date_day_mismatch` | Date weekday ≠ session day |
| `422` | `not_editable` | Update when not rejected |

---

## 6. cURL

```bash
# Form
curl -s "http://192.168.100.113:5000/api/v1/teacher/sessions/tasks/form?session_timetableID=4577&task_date=2026-12-09" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Assign
curl -s -X POST "http://192.168.100.113:5000/api/v1/teacher/sessions/tasks" \
  -H "Authorization: Bearer TOKEN" -H "Content-Type: application/json" \
  -d "{\"session_timetableID\":4577,\"task_date\":\"2026-12-09\",\"topic\":\"Algebra\",\"subtopic\":\"Linear\",\"task_description\":\"Solve worksheet questions 1-10\"}"
```
