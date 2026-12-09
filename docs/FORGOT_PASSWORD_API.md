# Forgot Password — Mobile API

Web UI: `http://{HOST}/forgot-password` → `POST /auth/forgot-password`  
Mobile: **same logic**, public endpoint (no Bearer token).

Base: `{APP_URL}/api/v1`

---

## Endpoint

`POST /api/v1/auth/forgot-password`

Resets the account password to a random 8-letter password and **SMS**es it to the phone linked to that username (same as the website).

All prior mobile API tokens for that user are revoked after a successful reset.

---

## Headers

| Header | Value |
|---|---|
| `Accept` | `application/json` |
| `Content-Type` | `application/json` or `application/x-www-form-urlencoded` |
| `Accept-Language` | `sw` (default) or `en` |

No `Authorization` header.

---

## Body

| Field | Required | Notes |
|---|---|---|
| `username` | yes | Login username: teacher/staff **employee number**, school **registration number** (Admin), or parent/watchman **phone** |

Phone usernames also accept `0XXXXXXXXX` / `255XXXXXXXXX` / 9-digit local forms; the server tries equivalent formats.

```json
{ "username": "T007" }
```

---

## Success `200`

```json
{
  "success": true,
  "message": "Password mpya imetumwa kwenye namba yako ya simu ********1234",
  "masked_phone": "********1234",
  "user_type": "Teacher",
  "next_step": "login_then_change_password"
}
```

App flow after success:

1. Show `message` (password was SMS’d; never shown in the JSON).
2. Send user to **Login** with the same username.
3. Prefer **Change password** right after login (`POST /api/v1/auth/password`).

---

## Errors

| Status | When |
|---|---|
| `422` | Missing `username`, or phone not found for the account |
| `404` | No user for that username |
| `429` | Too many attempts (max **3** per IP+username in **10 minutes**). Body includes `retry_after` (seconds) |

Example `429`:

```json
{
  "success": false,
  "message": "Jaribio limetimia. Jaribu tena baada ya sekunde 412.",
  "retry_after": 412
}
```

---

## Username → phone lookup (same as web)

| `user_type` | Username meaning | Phone source |
|---|---|---|
| Admin | School registration number | `schools.phone` |
| Teacher | Employee number | `teachers.phone_number` |
| Staff | Employee number | other staff `phone_number` |
| Parent / Watchman | Phone as username | username itself |

---

## cURL

```bash
curl -X POST "http://192.168.100.113:5000/api/v1/auth/forgot-password" \
  -H "Accept: application/json" \
  -H "Accept-Language: en" \
  -H "Content-Type: application/json" \
  -d "{\"username\":\"T007\"}"
```

---

## Notes for the app

- Do **not** expect the new password in the API response — only SMS.
- Rate limit is shared with the web form’s same controller method when called via this API path.
- After reset, old Bearer tokens stop working (`401`); user must log in again with the SMS password.
