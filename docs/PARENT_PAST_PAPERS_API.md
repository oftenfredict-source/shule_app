# Parent Past Papers — Mobile API

Web UI: `http://{HOST}/parentPastPapers`  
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

## 1. Flow

```text
1. GET /past-papers
      → list children (studentID, name, class)
2. Tap a child → GET /past-papers/students/{studentID}/subjects
      → list child's subjects + past paper count per subject
3. Tap a subject → GET /past-papers/students/{studentID}/subjects/{classSubjectID}
      → list past papers (title, filename, teacher, view/download URLs)
4. View inline:  GET /files/past-papers/{noteID}?inline=1
   Download:     GET /files/past-papers/{noteID}
```

---

## 2. Endpoints

| Action | Endpoint |
|---|---|
| Children list | `GET /past-papers` |
| Child's subjects | `GET /past-papers/students/{studentID}/subjects` |
| Subject's past papers | `GET /past-papers/students/{studentID}/subjects/{classSubjectID}` |
| View file inline | `GET /files/past-papers/{noteID}?inline=1` |
| Download file | `GET /files/past-papers/{noteID}` |

*(All `/past-papers/*` endpoints automatically filter to `kind=past_paper`.)*

---

## 3. cURL

```bash
# Children
curl -s "http://192.168.100.113:5000/api/v1/parent/past-papers" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Child subjects
curl -s "http://192.168.100.113:5000/api/v1/parent/past-papers/students/8606/subjects" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Subject past papers
curl -s "http://192.168.100.113:5000/api/v1/parent/past-papers/students/8606/subjects/1573" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
