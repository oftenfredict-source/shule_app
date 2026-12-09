# Teacher Home Package — Mobile API

Web UI: `/teacherSubjects` → **select subject card** → **Home Package**  
Mobile base: `{HOST}/api/v1/teacher`  
Auth: `Authorization: Bearer {token}` (teacher only)

Same rules as the website: pick a teaching subject first, then holidays / upload / list for that subject only.

---

## 0. Headers

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Accept-Language` | `en` or `sw` |
| `Content-Type` | `multipart/form-data` when uploading/updating a file |

Never send `teacherID` / `schoolID`.

---

## 1. Required flow — select subject first

```text
1. GET /home-packages/subjects
      → show picker (subject name + class)
2. Teacher selects one subject → keep class_subjectID
3. GET /home-packages/holidays?class_subjectID={id}
   or  GET /subjects/{classSubjectID}/home-packages/holidays
4. GET /home-packages?class_subjectID={id}[&holidayID=]
   or  GET /subjects/{classSubjectID}/home-packages
5. Upload / edit / delete / view / download for that subject
```

Without `class_subjectID`, holidays and list return **422** with `error_code: "subject_required"`.

---

## 2. Endpoints

All paths relative to `/api/v1/teacher`.

### 2.1 Select subject (picker)

`GET /home-packages/subjects`

Use this screen before anything else (same idea as `/teacherSubjects` cards).

**200**

```json
{
  "success": true,
  "message": "Select a subject to manage Home Package",
  "subjects": [
    {
      "class_subjectID": 318,
      "subjectID": 44,
      "subject_name": "Biology",
      "subject_code": "BIO",
      "class_label": "Form 2 - A",
      "classID": 9,
      "subclassID": 21,
      "level": "O_Level",
      "packages_count": 1
    }
  ]
}
```

| Field | Use |
|---|---|
| `class_subjectID` | **Required** on all later Home Package calls |
| `subject_name` + `class_label` | Row title in the picker |
| `packages_count` | Badge (packages already uploaded this year) |
| `level` | O_Level / A_Level / Primary (informational) |

Empty list → teacher has no active teaching subjects.

You may also reuse `GET /subjects` if the app already has a subject screen; still pass that item’s `class_subject_id` / `class_subjectID` into Home Package APIs.

---

### 2.2 Holidays for the selected subject

`GET /home-packages/holidays?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/home-packages/holidays`

**200**

```json
{
  "success": true,
  "holidays": [
    {
      "holidayID": 12,
      "holiday_name": "Midterm Break",
      "start_date": "2026-05-01",
      "end_date": "2026-05-10",
      "type": "Midterm",
      "has_package": true
    }
  ],
  "academic_yearID": 41,
  "level": "O_Level",
  "subject_name": "Biology",
  "class_subjectID": 318
}
```

`has_package: true` → already uploaded for this subject + holiday (edit/delete instead of new upload).

| HTTP | Meaning |
|---|---|
| `422` | Subject not selected (`subject_required`) |
| `403` | Subject not taught by this teacher |

---

### 2.3 List packages for the selected subject

`GET /home-packages?class_subjectID={id}`  
Alias: `GET /subjects/{classSubjectID}/home-packages`  
Optional: `&holidayID={id}`

**200**

```json
{
  "success": true,
  "packages": [
    {
      "home_packageID": 7,
      "title": "Holiday exercises",
      "original_filename": "biology_midterm.pdf",
      "level": "O_Level",
      "level_label": "O-Level",
      "subject_name": "Biology",
      "class_label": "Form 2 - A",
      "class_subjectID": 318,
      "holidayID": 12,
      "holiday_name": "Midterm Break",
      "holiday_dates": "01/05/2026 - 10/05/2026",
      "academic_yearID": 41,
      "year_label": "2026",
      "mime_type": "application/pdf",
      "created_at": "04/12/2026 14:22",
      "view_url": "https://host/api/v1/teacher/home-packages/7/view",
      "download_url": "https://host/api/v1/teacher/home-packages/7/download"
    }
  ]
}
```

`view_url` / `download_url` need the same Bearer token.

---

### 2.4 Upload (create)

`POST /home-packages` · `multipart/form-data`

| Field | Required | Notes |
|---|---|---|
| `class_subjectID` | **yes** | From subject picker |
| `holidayID` | yes | From holidays list |
| `title` | no | Defaults to file name |
| `file` | yes | pdf / doc / docx · max 10 MB |

**200** `{ "success": true, "message": "Home package saved successfully", "package": {…} }`

One package per `class_subjectID` + `holidayID`. Duplicate → `422`.

---

### 2.5 Update

`POST /home-packages/{homePackageID}` · `multipart/form-data`

Optional: `class_subjectID`, `holidayID`, `title`, `file` (file only if replacing).

---

### 2.6 Delete

`DELETE /home-packages/{homePackageID}`

---

### 2.7 View / download file

| Purpose | Endpoint |
|---|---|
| Inline | `GET /home-packages/{homePackageID}/view` |
| Download | `GET /home-packages/{homePackageID}/download` |

Binary file response (not JSON).

---

## 3. UI mapping

| Screen | API |
|---|---|
| Subject list (first screen) | `GET /home-packages/subjects` |
| After tap subject → holidays | `GET …/holidays?class_subjectID=` |
| My Packages | `GET …/home-packages?class_subjectID=` |
| Save | `POST /home-packages` (+ `class_subjectID`) |
| Edit / Delete / View | as above |

---

## 4. Quick test

```bash
TOKEN='…'
BASE='http://192.168.100.113:5000/api/v1/teacher'

# 1) Pick subject
curl -s -H "Authorization: Bearer $TOKEN" "$BASE/home-packages/subjects"

# 2) Use class_subjectID from step 1
CS=318
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/home-packages/holidays?class_subjectID=$CS"
curl -s -H "Authorization: Bearer $TOKEN" \
  "$BASE/subjects/$CS/home-packages"
```

Related: `docs/TEACHER_MOBILE_API.md` · Parent side: `docs/PARENT_MOBILE_API.md`.
