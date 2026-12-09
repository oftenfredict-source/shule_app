# Teacher Incidents — Mobile API

Web UI: `http://{HOST}/teacher/incidents`  
(Shared page with Suggestions: `/teacher/suggestions`)  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same flow as the website: **Send** an incident to Admin, **View** your list with status / admin reply, **Report** stats (total / pending / approved / rejected). Optional date filters.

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
| **Send** | Compose incident message → Admin |
| **View** | List my incidents + status + admin response |
| **Report** | Counts: total / pending / approved / rejected |

Tabs on the website: **Suggestions** · **Incidents** (this doc focuses on Incidents; Suggestions uses the same endpoints under `/suggestions`).

---

## 2. Required flow

```text
1. GET  /incidents/hub                         → tabs + sections + stats + preview
2. Send:  POST /incidents   { "message": "..." }
3. View:  GET  /incidents?section=view
4. Open:  GET  /incidents/{feedbackID}
5. Report: GET /incidents?section=report       → use stats block
```

Optional filters on list/hub: `date_from`, `date_to`, `status=pending|approved|rejected`.

---

## 3. Hub

`GET /incidents/hub`

**200**

```json
{
  "success": true,
  "title": "Incidents",
  "web_path": "/teacher/incidents",
  "type": "incident",
  "tabs": {
    "suggestions": { "endpoint": "GET /suggestions/hub", "active": false },
    "incidents": { "endpoint": "GET /incidents/hub", "active": true }
  },
  "sections": {
    "send": { "endpoint": "POST /incidents" },
    "view": { "endpoint": "GET /incidents?section=view", "count": 1 },
    "report": {
      "endpoint": "GET /incidents?section=report",
      "stats": { "total": 1, "pending": 1, "approved": 0, "rejected": 0 }
    }
  },
  "stats": { "total": 1, "pending": 1, "approved": 0, "rejected": 0 },
  "preview": [ /* first 5 */ ]
}
```

Opening the hub marks incidents as read by the teacher (clears `unread_incidents` badge).

---

## 4. List (View / Report)

`GET /incidents`  
`GET /incidents?section=view&date_from=2026-12-01&date_to=2026-12-31&status=pending`

**200**

```json
{
  "success": true,
  "title": "Incidents",
  "type": "incident",
  "stats": { "total": 1, "pending": 1, "approved": 0, "rejected": 0 },
  "items": [
    {
      "feedbackID": 12,
      "type": "incident",
      "message": "Broken window in Form One A",
      "status": "pending",
      "status_label": "Pending",
      "admin_response": null,
      "has_admin_response": false,
      "response_due_date": null,
      "responded_at": null,
      "created_at": "2026-12-08 14:54:07",
      "created_date": "2026-12-08",
      "actions": { "detail": "GET /incidents/12" }
    }
  ]
}
```

Status values: `pending` · `approved` · `rejected`.

---

## 5. Detail

`GET /incidents/{feedbackID}`

Returns one incident (only your own). Includes `admin_response` when Admin has replied.

---

## 6. Send incident

`POST /incidents`

```json
{ "message": "Broken window in Form One A — reported at break time." }
```

`type` is forced to `incident` on this path.  
Compat: `POST /feedback` with `{ "type": "incident", "message": "..." }`.

**200**

```json
{
  "success": true,
  "message": "Message sent successfully.",
  "type": "incident",
  "item": { "feedbackID": 13, "status": "pending", "message": "..." }
}
```

Admin may receive an SMS notification (same as website). New incidents start as **pending**.

---

## 7. Suggestions (same API)

| Incidents | Suggestions |
|---|---|
| `GET /incidents/hub` | `GET /suggestions/hub` |
| `GET /incidents` | `GET /suggestions` |
| `GET /incidents/{id}` | `GET /suggestions/{id}` |
| `POST /incidents` | `POST /suggestions` |

---

## 8. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `404` | `feedback_not_found` | Not yours / missing |
| `422` | `validation_failed` | Missing / empty `message` |

---

## 9. cURL

```bash
# Hub
curl -s "http://192.168.100.113:5000/api/v1/teacher/incidents/hub" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# List
curl -s "http://192.168.100.113:5000/api/v1/teacher/incidents?section=view" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Send
curl -s -X POST "http://192.168.100.113:5000/api/v1/teacher/incidents" \
  -H "Authorization: Bearer TOKEN" -H "Content-Type: application/json" \
  -d "{\"message\":\"Demo incident from mobile API\"}"
```

---

## 10. Note

This is **teacher → admin feedback incidents**, not store inventory damaged/lost incidents (`/inventory/incidents`).
