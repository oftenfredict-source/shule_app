# Teacher Enroll Student — Mobile API

Web UI: `/AdmitedClasses` → **Manage** → **Enroll Student**  
Modal tabs: **Enroll Student** · **Enrolled**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (class teacher of the stream)

Same logic as website Quick Enroll (`quick_enroll_*`). Stream is **locked** to the class teacher’s subclass (like the website teacher modal).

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
1. GET /my-class/manage/{subclassID}     → tap Enroll Student
2. GET /my-class/enroll/hub?subclassID=  → tabs + counts
3. Tab Enroll:
     GET  /my-class/enroll/candidates?subclassID=&unenrolled_only=1
     POST /my-class/enroll   { subclassID, studentIDs: [...] }
4. Tab Enrolled:
     GET  /my-class/enroll/enrolled?subclassID=
     POST /my-class/enroll/remove   { enrollmentIDs: [...] }
```

If a selected student is Active in another class, that enrollment is **closed** (status updated, history kept), then they join this stream — same as the website.

---

## 2. Hub

`GET /my-class/enroll/hub?subclassID=202`

**200**

```json
{
  "success": true,
  "title": "Enroll Student",
  "target_label": "FORM ONE FORM ONE A",
  "locked_subclassID": 202,
  "tabs": {
    "enroll": {
      "label": "Enroll Student",
      "count": 12,
      "endpoint": "GET /my-class/enroll/candidates?subclassID=202&unenrolled_only=1"
    },
    "enrolled": {
      "label": "Enrolled",
      "count": 6,
      "endpoint": "GET /my-class/enroll/enrolled?subclassID=202"
    }
  }
}
```

---

## 3. Candidates (Enroll tab)

`GET /my-class/enroll/candidates?subclassID=202&unenrolled_only=1`

| Query | Default | Notes |
|---|---|---|
| `subclassID` | required | Class teacher stream |
| `unenrolled_only` | `1` | Website “Not enrolled only” checkbox |
| `search` | — | Admission / name |
| `limit` | server default | Cap applied by web controller |

**200** — `students[]` with `studentID`, `admission_number`, `full_name`, `gender`, `photo_url`, `is_enrolled`, `current_class`, `status_label`, `selectable`.

---

## 4. Assign to class

`POST /my-class/enroll`

```json
{
  "subclassID": 202,
  "studentIDs": [758553780, 758553781]
}
```

**200**

```json
{
  "success": true,
  "message": "2 student(s) enrolled into FORM ONE FORM ONE A by …",
  "enrolled_count": 2,
  "reassigned": [],
  "class_label": "FORM ONE FORM ONE A",
  "next_step": "GET /my-class/enroll/enrolled?subclassID=202"
}
```

`reassigned` lists students moved from another Active class.

---

## 5. Enrolled tab

`GET /my-class/enroll/enrolled?subclassID=202&search=`

**200** — `students[]` with `enrollmentID`, `studentID`, names, `joined_date`, `enrolled_by`.

---

## 6. Remove enrollment

`POST /my-class/enroll/remove`

```json
{ "enrollmentIDs": [101, 102] }
```

Closes Active enrollments (does **not** delete history) — same as website.

---

## 7. Errors

| Status | When |
|---|---|
| `401` | Bad token |
| `403` | Not class teacher of `subclassID` |
| `422` | Missing `subclassID` / `studentIDs` / `enrollmentIDs`, or no current academic year |

---

## 8. cURL

```bash
# Hub
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/enroll/hub?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Candidates
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/enroll/candidates?subclassID=202&unenrolled_only=1" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Enroll
curl -s -X POST "http://192.168.100.113:5000/api/v1/teacher/my-class/enroll" \
  -H "Authorization: Bearer TOKEN" -H "Content-Type: application/json" \
  -d "{\"subclassID\":202,\"studentIDs\":[758553780]}"

# Enrolled list
curl -s "http://192.168.100.113:5000/api/v1/teacher/my-class/enroll/enrolled?subclassID=202" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
