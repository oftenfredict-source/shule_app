# Teacher My Tasks — Mobile API

Web UI: `http://{HOST}/teacher/my-tasks`  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Lists **session tasks** you assigned from **My Sessions** (`/teacher/my-sessions`). Filter by status / date, open details, edit & resubmit when rejected.

Not the same as Goals / SGPM My Tasks (`/goals/*`, `/sgpm/tasks`).

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` for POST |

Never send `teacherID` / `schoolID`.

---

## 1. Screens (same as website)

| Section | Purpose |
|---|---|
| Filters | Status (`pending` / `approved` / `rejected`) + single date |
| Table | Date · Subject/Class · Topic · Status · Actions |
| Details | Description + admin comment + reviewed-by |
| Edit | Only when **rejected** → resubmit |
| Assign CTA | Go to Sessions to create a new task |

---

## 2. Flow

```text
1. GET /tasks/hub                         → stats + filters + preview
2. GET /tasks?status=pending&date=        → full list
3. GET /tasks/{session_taskID}            → details row
4. (rejected) GET /tasks/{id}/edit
5. (rejected) POST /tasks/{id}/resubmit   or POST /sessions/tasks/{id}
6. New task: GET /sessions?week=0 → Assign Task API
```

Assign new: **`docs/TEACHER_SESSION_ASSIGN_TASK_API.md`**.

---

## 3. Hub

`GET /tasks/hub`

**200**

```json
{
  "success": true,
  "title": "My Tasks",
  "web_path": "/teacher/my-tasks",
  "stats": { "total": 3, "pending": 2, "approved": 0, "rejected": 1 },
  "filters": {
    "status": { "options": [/* All / pending / approved / rejected */], "current": null },
    "date": { "type": "date", "current": null },
    "apply": "GET /tasks?status=&date="
  },
  "preview": [ /* up to 10 tasks */ ],
  "assign_from": {
    "label": "Assign from Sessions",
    "endpoint": "GET /sessions?week=0",
    "web_path": "/teacher/my-sessions"
  }
}
```

Optional query on hub too: `?status=pending&date=2026-12-11`.

---

## 4. List

`GET /tasks`  
`GET /tasks?status=pending`  
`GET /tasks?date=2026-12-11`  
`GET /tasks?status=rejected&date=2026-12-11`

**200**

```json
{
  "success": true,
  "title": "My Tasks",
  "filters": { "status": "pending", "date": null },
  "stats": { "total": 3, "pending": 2, "approved": 0, "rejected": 1 },
  "counts": { "total": 3, "returned": 2 },
  "tasks": [
    {
      "session_taskID": 4,
      "session_timetableID": 4578,
      "task_date": "2026-12-11",
      "task_date_formatted": "11 Dec 2026",
      "status": "pending",
      "status_label": "Pending",
      "topic": "Assign Task API probe",
      "subtopic": "Mobile form",
      "subject_name": "Mathematics",
      "class_label": "FORM ONE - FORM ONE A",
      "time_range": "10:00 AM - 10:40 AM",
      "has_admin_comment": false,
      "can_edit": false,
      "actions": {
        "detail": "GET /tasks/4",
        "edit": null,
        "resubmit": null
      }
    }
  ]
}
```

Show **Edit** only when `can_edit=true` (status `rejected`).

---

## 5. Detail

`GET /tasks/{session_taskID}`

Includes `task_description`, `admin_comment`, `approver_name`, `approved_at`, `reviewed_label`.

---

## 6. Edit & resubmit (rejected only)

`GET /tasks/{session_taskID}/edit` → form with current topic/subtopic/description.

`POST /tasks/{session_taskID}/resubmit`  
(alias: `POST /sessions/tasks/{session_taskID}`)

```json
{
  "topic": "Algebra (revised)",
  "subtopic": "Linear equations",
  "task_description": "Updated description at least 10 chars"
}
```

Resets status to **pending**, clears admin comment.

---

## 7. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `404` | `task_not_found` | Not yours / missing |
| `422` | `not_editable` | Edit/resubmit when not rejected |
| `422` | `validation_failed` | Missing topic / description &lt; 10 |

---

## 8. cURL

```bash
# Hub
curl -s "http://192.168.100.113:5000/api/v1/teacher/tasks/hub" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# List pending
curl -s "http://192.168.100.113:5000/api/v1/teacher/tasks?status=pending" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Detail
curl -s "http://192.168.100.113:5000/api/v1/teacher/tasks/4" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
