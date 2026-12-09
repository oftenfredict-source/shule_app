# Parent Home Packages — Mobile API

Web UI: `http://{HOST}/parentHomePackages`  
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

## 1. Flow (Holiday → Child → Subject → View / Download)

```text
1. Select Holiday:
   GET /home-packages
      → holidays[] (holidayID, holiday_name, dates, package_count_label)

2. Select Child (from holiday details or /children):
   GET /home-packages/holidays/{holidayID}
      → students[] (studentID, student_name, class_label, subjects_path)

3. Select Subject (shows count + teacher per subject):
   GET /home-packages/holidays/{holidayID}/students/{studentID}/subjects
      → subjects[] (package_count, subject_name, teacher_name, open_path)

4. View & Download packages for that subject:
   GET /home-packages/holidays/{holidayID}/students/{studentID}/subjects/{classSubjectID}
      → packages[] (title, original_filename, actions.view, actions.download)

5. Open / Save file:
   View inline:  GET /files/home-packages/{homePackageID}?inline=1
   Download:     GET /files/home-packages/{homePackageID}
```

---

## 2. Step 1 — Holidays List

`GET /home-packages`

```json
{
  "success": true,
  "data": {
    "title": "Home Packages",
    "holidays": [
      {
        "holidayID": 13,
        "holiday_name": "Midterm Break (Term 1)",
        "dates": "16/03/2026 - 22/03/2026",
        "package_count": 1,
        "package_count_label": "1 Home Package",
        "open_path": "/home-packages/holidays/13"
      }
    ]
  }
}
```

---

## 3. Step 2 — Holiday + Children

`GET /home-packages/holidays/{holidayID}`

Returns `holiday`, `students[]` (each with `subjects_path`), and `packages[]`.

---

## 4. Step 3 — Child's Subjects (with counts & teacher)

`GET /home-packages/holidays/{holidayID}/students/{studentID}/subjects`

```json
{
  "success": true,
  "holiday": {
    "holidayID": 13,
    "holiday_name": "Midterm Break (Term 1)",
    "dates": "16/03/2026 - 22/03/2026"
  },
  "student": {
    "studentID": 8606,
    "student_name": "Christina Okello",
    "class_label": "FORM ONE - FORM ONE A"
  },
  "subjects": [
    {
      "class_subjectID": 1576,
      "subject_initials": "BI",
      "subject_name": "Biology",
      "subject_code": "BIO",
      "teacher_name": "Asha Mwangi",
      "package_count": 0,
      "open_path": "/home-packages/holidays/13/students/8606/subjects/1576"
    },
    {
      "class_subjectID": 1575,
      "subject_initials": "EN",
      "subject_name": "English",
      "subject_code": "ENG",
      "teacher_name": "Asha Mwangi",
      "package_count": 1,
      "open_path": "/home-packages/holidays/13/students/8606/subjects/1575"
    }
  ]
}
```

---

## 5. Step 4 — Subject's Home Packages

`GET /home-packages/holidays/{holidayID}/students/{studentID}/subjects/{classSubjectID}`

```json
{
  "success": true,
  "holiday": { "holidayID": 13, "holiday_name": "Midterm Break (Term 1)", "dates": "16/03/2026 - 22/03/2026" },
  "studentID": 8606,
  "subject": { "class_subjectID": 1575, "subject_name": "English", "subject_code": "ENG" },
  "package_count": 1,
  "package_count_label": "1 Home Package",
  "packages": [
    {
      "home_packageID": 6,
      "subject_initials": "EN",
      "subject_name": "English",
      "subject_code": "ENG",
      "class_label": "FORM ONE - FORM ONE A",
      "title": "TANGAZO_LA_AJIRA",
      "original_filename": "TANGAZO_LA_AJIRA.pdf",
      "teacher_name": "Asha Mwangi",
      "actions": {
        "view": "GET /files/home-packages/6?inline=1",
        "download": "GET /files/home-packages/6"
      }
    }
  ]
}
```

---

## 6. View / Download File

- **View inline:** `GET /files/home-packages/{homePackageID}?inline=1`
- **Download:** `GET /files/home-packages/{homePackageID}`
