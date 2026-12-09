# Teacher Permissions (HR) — Mobile API

Web UI: `/teacher/permissions` → **Request / Pending / Completed / Rejected**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Create uses the same store as the website: `POST /permissions`.  
**Lists for Pending / Completed / Rejected use the clean JSON endpoints below** (do **not** rely on `GET /permissions?tab=…` for lists — that bridge returns page view data and apps often show “no data”).

Supporting document is **required** on create. All fields for the chosen time mode are mandatory.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `multipart/form-data` for `POST /permissions` |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow

```text
1. GET  /permissions/hub
      → tab counts / unread
2. POST /permissions   (multipart + attachment)
3. GET  /permissions/pending
      → pending list (JSON)
4. GET  /permissions/approved
      → completed / approved list
5. GET  /permissions/rejected
      → rejected list
6. Optional: progress / attachment / PDF
```

---

## 2. List APIs (Pending / Approved / Rejected)

All paths relative to `/api/v1/teacher`.

| Tab (web) | Endpoint |
|---|---|
| Pending | `GET /permissions/pending` |
| Completed | `GET /permissions/approved` |
| Rejected | `GET /permissions/rejected` |
| Any | `GET /permissions/list?status=pending\|approved\|rejected` |
| Hub counts | `GET /permissions/hub` |

### Optional filters (same as web)

| Param | Notes |
|---|---|
| `filter_type` | `all` (default) · `range` · `month` · `year` |
| `date_from` / `date_to` | when `filter_type=range` |
| `filter_month` / `filter_month_year` | when `filter_type=month` |
| `filter_year` | when `filter_type=year` |

**Important:** hours-mode requests have `start_date = null`. These list endpoints filter on `COALESCE(start_date, DATE(created_at))` so hours requests still appear. Prefer `filter_type=all` after create.

### 2.1 Hub

`GET /permissions/hub`

```json
{
  "success": true,
  "tabs": {
    "pending": { "key": "pending", "count": 2, "unread": 0, "endpoint": "GET /permissions/pending" },
    "approved": { "key": "approved", "count": 0, "unread": 0, "endpoint": "GET /permissions/approved" },
    "rejected": { "key": "rejected", "count": 0, "unread": 0, "endpoint": "GET /permissions/rejected" }
  }
}
```

### 2.2 Pending / Approved / Rejected list

`GET /permissions/pending`  
`GET /permissions/approved`  
`GET /permissions/rejected`

**200**

```json
{
  "success": true,
  "status": "pending",
  "tab": "pending",
  "count": 2,
  "permissions": [
    {
      "permissionID": 94,
      "status": "pending",
      "time_mode": "hours",
      "days_count": null,
      "start_date": null,
      "end_date": null,
      "start_time": "09:00",
      "end_time": "16:00",
      "period_label": "09:00 – 16:00",
      "reason_type": "medical",
      "reason_description": "Clinic visit",
      "admin_response": null,
      "has_attachment": true,
      "attachment_url": "http://…/storage/uploads/permissions/….jpg",
      "attachment_endpoint": "GET /permissions/94/attachment",
      "pdf_endpoint": "GET /permissions/94/pdf",
      "progress_endpoint": "GET /permissions/progress?permissionID=94",
      "created_at": "2026-12-07 13:01:59",
      "can_edit_resubmit": false
    }
  ],
  "items": [],
  "message": "2 pending request(s)"
}
```

`items` is an **alias** of `permissions` (same array). Use either.

Opening a list marks those rows as read for the requester (same as website).

| Field | UI |
|---|---|
| `period_label` | Date range or hours range |
| `has_attachment` / `attachment_endpoint` | Open supporting document |
| `progress_endpoint` | Approval chain progress |
| `can_edit_resubmit` | true only when `status=rejected` |

---

## 3. Create / resubmit

`POST /permissions` · `multipart/form-data`

| Field | Rules |
|---|---|
| `time_mode` | `days` or `hours` (**required**) |
| `reason_type` | `medical` · `official` · `professional` · `emergency` · `other` |
| `reason_description` | min 5 |
| `attachment` | `pdf,jpg,jpeg,png` max 5MB (**required** on new) |
| `start_date` / `end_date` / `days_count` | required when `days` (working days ≤ 7) |
| `start_time` / `end_time` | required when `hours` (`H:i`, end after start) |
| `permission_id` | rejected ID to resubmit |
| `remove_attachment` | `1` to drop existing file on resubmit |

**200** `{ "success": true, "message": "…" }`  
Then call `GET /permissions/pending` to refresh the list.

---

## 4. Details helpers

| Action | Endpoint |
|---|---|
| Progress | `GET /permissions/progress?permissionID={id}` |
| Attachment | `GET /permissions/{permissionID}/attachment` |
| PDF | `GET /permissions/{permissionID}/pdf` |

Approvals (chain members only): `GET /permission-approvals`, `POST /permission-approvals/approve|reject`.

---

## 5. Why Pending looked empty

1. App used `GET /permissions?tab=pending` (Blade view bridge) instead of `GET /permissions/pending`.
2. Or app applied a date filter on `start_date` only — **hours** requests have `start_date = null` and disappear.

Use:

```text
GET /permissions/pending
GET /permissions/approved
GET /permissions/rejected
```

---

## 6. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

curl -s -H "Authorization: Bearer $TOKEN" "$BASE/permissions/hub"
curl -s -H "Authorization: Bearer $TOKEN" "$BASE/permissions/pending"
curl -s -H "Authorization: Bearer $TOKEN" "$BASE/permissions/approved"
curl -s -H "Authorization: Bearer $TOKEN" "$BASE/permissions/rejected"
```

Related: `docs/TEACHER_MOBILE_API.md` (HR section).
