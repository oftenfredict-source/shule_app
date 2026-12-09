# Teacher Parents/Guardians — Mobile API

Web UI: `/AdmitedClasses` → **Manage** → **View Parents** (`viewParentsModal`)  
Title on website: **Parents/Guardians**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Lists parents/guardians of **Active enrolled** students in the class/stream (enrollment-first — works when `students.subclassID` is null). Same view / edit / delete / PDF actions as the website modal.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `multipart/form-data` for update with photo |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow

```text
1. GET /my-class/manage/{subclassID}        → tap View Parents
2. GET /my-class/parents/hub?subclassID=    → total + preview
3. GET /my-class/parents?subclassID=        → full list
4. Optional: detail / edit / update / delete / export PDF
```

Coordinator:

```text
GET /my-class/parents/hub?classID={id}&coordinator=true
GET /my-class/parents?classID={id}&coordinator=true
```

---

## 2. Hub

`GET /my-class/parents/hub?subclassID=202`

**200** — `title`, `class`, `total`, `parents_preview` (first 5), `endpoints`.

---

## 3. List

`GET /my-class/parents?subclassID=202`

**200**

```json
{
  "success": true,
  "title": "Parents/Guardians",
  "class": {
    "subclassID": 202,
    "class_name": "FORM ONE",
    "subclass_name": "FORM ONE A",
    "display_name": "FORM ONE FORM ONE A"
  },
  "counts": { "total": 5, "with_account": 2, "without_account": 3 },
  "parents": [
    {
      "parentID": 12,
      "full_name": "Jane Doe",
      "phone": "2557…",
      "email": null,
      "occupation": "Teacher",
      "photo_url": "https://…",
      "parent_of": "Daniel Ngugi, …",
      "student_count_in_class": 1,
      "has_account": true,
      "actions": {
        "detail": "GET /my-class/parents/detail/12",
        "edit": "GET /my-class/parents/edit/12",
        "delete": "DELETE /my-class/parents/12"
      }
    }
  ]
}
```

---

## 4. View / Edit / Update / Delete

| Action | Method | Path |
|---|---|---|
| View details | `GET` | `/my-class/parents/detail/{parentID}` |
| Edit form | `GET` | `/my-class/parents/edit/{parentID}` |
| Save | `POST` | `/my-class/parents/update` |
| Delete | `DELETE` | `/my-class/parents/{parentID}` |

### Detail

Returns particulars + linked `students[]` (with enrollment class label).

### Edit form

Same fields as website Edit Parent modal + `form_sections`:

- Required: `first_name`, `last_name`, `phone`
- Optional: `middle_name`, `gender`, `email`, `occupation`, `national_id`, `address`, `photo`

### Update

`POST /my-class/parents/update`

- Prefer `multipart/form-data` when uploading `photo` (jpg/jpeg/png ≤10MB).
- Body must include `parentID` + editable fields.

### Delete

Fails with `error_code: parent_has_students` if the parent still has students assigned (same as website).

---

## 5. Export PDF data

`GET /my-class/parents/export/pdf?subclassID=202`

Returns the same JSON payload as website `get_parents_for_pdf` (`school`, `subclassName`, `parents[]`) for client-side PDF rendering.

Compat: `GET /my-class/parents/pdf/{subclassID}`

---

## 6. Errors

| Status | `error_code` | When |
|---|---|---|
| `401` | — | Bad token |
| `403` | `forbidden_subclass` / `forbidden_class` | Not assigned |
| `404` | `parent_not_found` | Wrong school / missing |
| `422` | `subclass_required` / `class_required` | Missing scope |
| `422` | `validation_failed` | Update validation |
| `400` | `parent_has_students` | Delete blocked |

---

## 7. cURL

```bash
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/parents/hub?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/parents?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/parents/detail/12" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
