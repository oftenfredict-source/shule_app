# Teacher System Attendance (GPS) — Mobile API

Web config: `/manageTeacherStaffAttendance` → **GPS campus** tab  
Mobile base: `{HOST}/api/v1/teacher`  
Menu suggestion: Main → **System Attendance** (schools without biometric devices)

GPS geofenced check-in / check-out. The device must be inside the school’s configured campus radius. Offline punches queue on the device and sync when online.

Related (view-only history): `docs/TEACHER_MY_ATTENDANCE_API.md`

---

## 0. Rules

| Header | Value |
|---|---|
| `Authorization` | `Bearer <token>` |
| `Accept` | `application/json` |
| `Content-Type` | `application/json` (POST bodies) |

Teacher tokens only.

### Preconditions

1. Admin enables GPS and saves campus lat/lng + radius on the website.
2. App has **location permission** (precise / high accuracy preferred).
3. App generates a stable **`device_key`** once (UUID) and stores it in secure storage (Keystore / Keychain). Never regenerate on reinstall if you can avoid it — reinstall may require Super Admin unlock.
4. `campus.is_ready === true` from the hub before showing Check In / Check Out buttons.
5. If `campus.is_ready === false`, show a message that GPS attendance is not configured for this school.
6. If `device_lock.requires_unlock === true`, block punches and tell the user to ask **Super Admin** to unlock.
7. If `schedule.is_working_day === false` (weekend / public holiday / non-working event), hide punch buttons.
8. Official work hours are for late/early reporting only — GPS sign-in and sign-out are allowed **any time** on a working day.

---

## 1. Process flow

```text
1. Open System Attendance
2. GET /system-attendance?device_key=…  → campus + schedule + today + device_lock
3. Server auto-closes any previous day left without sign-out (forgot checkout → work end time)
4. If device_lock.requires_unlock → show “Ask Super Admin to unlock”
5. If !schedule.is_working_day → show schedule.message (weekend/holiday)
6. Staff taps Check In or Check Out (only when today.can_check_in / can_check_out)
7. App reads GPS (lat / long), detects mock location if possible
8. POST /system-attendance/check-in  or  /check-out  (include device_key)
9. Server checks:
     a) working day (not weekend / public holiday)
     b) device_key matches locked phone (or first bind)
     c) geofence inside campus radius
     d) not mock GPS (if school rejects mock)
     YES → save punch (verify_mode=GPS), lock phone if first time
     NO  → HTTP 403/422 + message
10. History: GET /system-attendance/history
11. If offline: queue locally; on reconnect POST /system-attendance/sync
```

```text
Tap Check In / Out → working day? → device_key → GPS → Geofence → YES: Save | NO: Block
```

### Working day & time rules

Configured on website: `/manageTeacherStaffAttendance` → **GPS campus** (or Working time) tab.

| Rule | Behaviour |
|---|---|
| Weekend (Sat/Sun) | Punch blocked |
| Public / school holiday | Punch blocked (unless holiday has working-day override) |
| Sign-in / sign-out time | **Allowed any time** on a working day (no clock window block) |
| Per day limit | **One check-in and one check-out per calendar day** |
| After check-out | Day is **closed** until tomorrow (`today.day_closed = true`) |
| Official work start / end | Used for late/early reporting only |
| Forgot sign-out | Next hub open / next punch auto-closes previous open day at official **work end**; marked `auto-forgot-checkout` |

### Phone lock (anti-fraud / udanganyifu)

| Event | Result |
|---|---|
| First successful GPS punch | Account **locks** to that `device_key` |
| Later punch with same `device_key` | Allowed (if geofence OK) |
| Punch with a **different** `device_key` | **Blocked** until Super Admin unlocks |
| Super Admin unlock | Clears lock; next successful punch binds the new phone |

Super Admin UI: `/super-admin/gps-device-locks`

---

## 2. Screens (app)

1. Hub — campus, **schedule** (working day + windows), today, device lock  
2. Check In — only when `today.can_check_in`  
3. Check Out — only when `today.can_check_out`  
4. Weekend/holiday banner — when `schedule.is_working_day === false`  
5. History — day / month / range list of sign-in & sign-out  
6. Outside-radius / time-window / device alerts from server `message`  
7. Offline queue — sync when online  

---

## 3. Endpoints

### 3.1 Hub — `GET /system-attendance`

| Query | Required | Notes |
|---|---|---|
| `device_key` | recommended | Same stable phone ID used on punches; needed to know if *this* phone is locked |

Call on screen open and after each successful punch. Response includes `schedule`, `today`, `auto_closed` (forgotten sign-outs closed just now), `device_lock`, `campus`.

```json
{
  "success": true,
  "data": {
    "title": "System Attendance",
    "screen": "gps_attendance",
    "description": "GPS check-in / check-out when fingerprint devices are unavailable.",
    "campus": {
      "is_enabled": true,
      "is_configured": true,
      "is_ready": true,
      "latitude": -6.163,
      "longitude": 35.7516,
      "radius_meters": 150,
      "reject_mock_location": true
    },
    "today": {
      "attendance_date": "2026-12-04",
      "check_in_time": null,
      "check_out_time": null,
      "status": null,
      "verify_mode": null,
      "can_check_in": true,
      "can_check_out": false
    },
    "device_lock": {
      "is_locked": true,
      "is_this_device": true,
      "requires_unlock": false,
      "bound_device_name": "Samsung A14",
      "bound_at": "2026-12-01T07:55:00+03:00",
      "message": "This phone is locked for GPS attendance."
    },
    "teacher": { "id": 45, "name": "Amina …" },
    "instructions": [ "…" ],
    "actions": {
      "hub": "GET /system-attendance?device_key=",
      "check_in": "POST /system-attendance/check-in",
      "check_out": "POST /system-attendance/check-out",
      "sync_offline": "POST /system-attendance/sync"
    },
    "punch_fields": {
      "device_key": "required|string 8-64 — stable phone ID",
      "device_name": "optional|string — e.g. Samsung A14",
      "latitude": "required|number",
      "longitude": "required|number",
      "accuracy_m": "optional|number",
      "is_mock_location": "optional|boolean — flag mock GPS if detectable",
      "client_uuid": "optional|uuid — idempotency key for offline sync",
      "client_timestamp": "optional|ISO-8601 — device time when punched",
      "device_info": "optional|string"
    }
  }
}
```

| Field | App use |
|---|---|
| `campus.is_ready` | Gate the whole feature |
| `campus.latitude` / `longitude` / `radius_meters` | Optional: show map / distance preview client-side |
| `today.can_check_in` / `can_check_out` | Enable / disable buttons |
| `today.day_status` | `open` · `checked_in` · `closed` |
| `today.day_closed` | `true` after today’s check-out — hide both buttons until tomorrow |
| `today.message` | Short status text for the screen |
| `today.check_in_time` / `check_out_time` | Display today’s punches |
| `device_lock.requires_unlock` | `true` → hide punch buttons; show Super Admin unlock message |
| `device_lock.is_this_device` | `false` means locked to a different phone |
| `schedule.is_working_day` | `false` → weekend/holiday; show `schedule.message` |
| `schedule.check_in_window_start/end` | Reference only (late/early reports) — **not** enforced for punching |
| `schedule.check_out_deadline` | Reference only — sign-out allowed any time after check-in |
| `schedule.punch_time_restricted` | Always `false` for GPS |
| `auto_closed[]` | Previous days auto-closed for forgotten sign-out |

Example `schedule`:

```json
{
  "date": "2026-12-04",
  "is_working_day": true,
  "non_working_reason": null,
  "work_start_time": "08:00",
  "work_end_time": "15:00",
  "check_in_window_start": "05:00",
  "check_in_window_end": "10:00",
  "check_out_deadline": "18:00",
  "can_punch_today": true,
  "message": null
}
```

---

### 3.2 History — `GET /system-attendance/history`

Sign-in / sign-out history for the logged-in teacher.

| Query | Required | Notes |
|---|---|---|
| `filter_type` | no | `day` · `month` (default) · `range` |
| `date` | day | `YYYY-MM-DD` (defaults to today) |
| `month` | month | `1`–`12` |
| `year` | month | e.g. `2026` |
| `from` / `to` | range | `YYYY-MM-DD` |

```http
GET /api/v1/teacher/system-attendance/history?filter_type=month&month=12&year=2026
GET /api/v1/teacher/system-attendance/history?filter_type=day&date=2026-12-04
GET /api/v1/teacher/system-attendance/history?filter_type=range&from=2026-12-01&to=2026-12-15
```

```json
{
  "success": true,
  "data": {
    "title": "Attendance history",
    "screen": "gps_attendance_history",
    "filter": {
      "filter_type": "month",
      "month": 12,
      "year": 2026,
      "from": "2026-12-01",
      "to": "2026-12-31"
    },
    "work_times": { "work_start_time": "08:00", "work_end_time": "15:00" },
    "summary": {
      "days_with_records": 12,
      "complete_days": 10,
      "forgot_checkout_days": 1
    },
    "records": [
      {
        "attendance_date": "2026-12-04",
        "check_in_time": "2026-12-04T07:52:00+03:00",
        "check_out_time": "2026-12-04T15:10:00+03:00",
        "check_in_clock": "07:52",
        "check_out_clock": "15:10",
        "verify_mode": "GPS",
        "status": "1",
        "status_label": "Complete",
        "forgot_checkout": false,
        "auto_closed_forgot_checkout": false,
        "is_late": false
      }
    ],
    "actions": {
      "day": "GET /system-attendance/history?filter_type=day&date=YYYY-MM-DD",
      "month": "GET /system-attendance/history?filter_type=month&month=1-12&year=YYYY",
      "range": "GET /system-attendance/history?filter_type=range&from=YYYY-MM-DD&to=YYYY-MM-DD"
    }
  }
}
```

`status_label` values: `Complete` · `Forgot checkout` · `Auto closed (forgot checkout)` · `Absent`

---

### 3.3 Check in — `POST /system-attendance/check-in`

### 3.4 Check out — `POST /system-attendance/check-out`

Same body for both.

```json
{
  "device_key": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
  "device_name": "Pixel 7",
  "latitude": -6.16305,
  "longitude": 35.75165,
  "accuracy_m": 8.5,
  "is_mock_location": false,
  "client_uuid": "550e8400-e29b-41d4-a716-446655440000",
  "client_timestamp": "2026-12-04T08:30:00+03:00",
  "device_info": "Android 14 / Pixel 7",
  "was_offline": false
}
```

| Field | Required | Notes |
|---|---|---|
| `device_key` | **yes** | Stable phone ID (8–64 chars). Persist forever on the device |
| `device_name` | no | Friendly label shown to Super Admin |
| `latitude` | yes | WGS84, −90…90 |
| `longitude` | yes | WGS84, −180…180 |
| `accuracy_m` | no | Horizontal accuracy from the OS |
| `is_mock_location` | no | `true` if the OS / Play Services reports a mock provider |
| `client_uuid` | strongly recommended | UUID v4; required for safe offline sync (idempotent) |
| `client_timestamp` | recommended | Device time of the punch (ISO-8601). Used when syncing offline |
| `device_info` | no | Short device label (max 255) |
| `was_offline` | no | Set `true` if this request was originally queued offline |

#### Success (`200`)

```json
{
  "success": true,
  "message": "Checked in successfully.",
  "data": {
    "log_id": 12,
    "action": "check_in",
    "punched_at": "2026-12-04T08:30:00+03:00",
    "distance_m": 7.8,
    "radius_m": 150,
    "is_mock_location": false,
    "verify_mode": "GPS",
    "record": {
      "attendance_date": "2026-12-04",
      "check_in_time": "2026-12-04T08:30:00+03:00",
      "check_out_time": null,
      "status": "0"
    },
    "today": {
      "attendance_date": "2026-12-04",
      "check_in_time": "2026-12-04T08:30:00+03:00",
      "check_out_time": null,
      "status": "0",
      "verify_mode": "GPS",
      "can_check_in": false,
      "can_check_out": true
    }
  }
}
```

#### Rejected — outside geofence / mock GPS / bad state (`422`)

```json
{
  "success": false,
  "message": "You are outside the school campus. Distance: 1,212 m (allowed: 150 m). Move closer and try again.",
  "data": {
    "log_id": 13,
    "distance_m": 1212.0,
    "radius_m": 150,
    "is_within_geofence": false,
    "is_mock_location": false,
    "campus": { "latitude": -6.163, "longitude": 35.7516 },
    "today": { "…": "…" }
  }
}
```

Show `message` to the user. Typical reject reasons:

| Reason | Example `message` | HTTP |
|---|---|---|
| Weekend / public holiday | Attendance is not allowed today (…). | `422` |
| Different phone while locked | GPS attendance is locked to {name}. Ask Super Admin to unlock… | `403` (`data.device_mismatch: true`) |
| Outside radius | Distance vs allowed meters | `422` |
| Mock GPS | Mock / fake GPS location detected… | `422` |
| Already checked in | Already checked in today. | `422` |
| Check out without check in | Cannot check out before checking in. | `422` |
| Already checked out | Already checked out today. | `422` |
| Missing `device_key` | device_key is required… | `422` |
| GPS disabled at school | GPS attendance is not enabled or campus coordinates are not configured. | `403` |

Replaying the same `client_uuid` returns the previous result (`data.duplicate: true`) — safe for retries.

---

### 3.5 Offline sync — `POST /system-attendance/sync`

Call when connectivity returns. Send queued punches in chronological order. Max **50** records per request.

```json
{
  "records": [
    {
      "action": "check_in",
      "device_key": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "device_name": "Pixel 7",
      "latitude": -6.16305,
      "longitude": 35.75165,
      "accuracy_m": 10,
      "is_mock_location": false,
      "client_uuid": "550e8400-e29b-41d4-a716-446655440000",
      "client_timestamp": "2026-12-04T08:30:00+03:00",
      "device_info": "Android 14 / Pixel 7"
    },
    {
      "action": "check_out",
      "device_key": "a1b2c3d4-e5f6-7890-abcd-ef1234567890",
      "latitude": -6.1631,
      "longitude": 35.7517,
      "client_uuid": "660e8400-e29b-41d4-a716-446655440111",
      "client_timestamp": "2026-12-04T15:05:00+03:00"
    }
  ]
}
```

```json
{
  "success": true,
  "message": "Synced 2 accepted, 0 rejected.",
  "data": {
    "accepted": 2,
    "rejected": 0,
    "results": [
      {
        "index": 0,
        "client_uuid": "550e8400-e29b-41d4-a716-446655440000",
        "success": true,
        "message": "Checked in successfully.",
        "data": {}
      }
    ],
    "today": { "…": "…" }
  }
}
```

**App queue rules**

1. On tap while offline: generate `client_uuid`, store lat/lng/`client_timestamp`/`action` locally, show “Queued — will sync when online”.  
2. Do **not** mark the user present locally until the server accepts (or show “pending”).  
3. On sync success for a `client_uuid`, remove that row from the local queue.  
4. On sync reject (outside fence / mock), remove or mark failed and show the server `message`.  
5. Always send `client_uuid` so retries are idempotent.

---

## 4. Website UI → API map

| Website / intent | API |
|---|---|
| Admin sets campus coords (GPS campus tab) | Web only — not a teacher mobile route |
| Open System Attendance | `GET /system-attendance` |
| Tap Check In | `POST /system-attendance/check-in` |
| Tap Check Out | `POST /system-attendance/check-out` |
| Flush offline queue | `POST /system-attendance/sync` |
| Sign-in / sign-out history | `GET /system-attendance/history` |
| Full My Attendance report / PDF | `GET /attendance` (see My Attendance doc) |

Admin config fields (web):

| Setting | Tab | Meaning |
|---|---|---|
| Work start / end | Working time | Official hours + GPS check-in/out windows |
| Enable GPS System Attendance | GPS campus | `campus.is_enabled` |
| Campus latitude / longitude | GPS campus | Geofence centre |
| Allowed radius (meters) | GPS campus | Max distance from centre (20–5000) |
| Reject mock / fake GPS | GPS campus | Block punches with `is_mock_location: true` |

---

## 5. Integrity notes for the mobile client

1. Prefer high-accuracy GPS; wait until a fix is available before POSTing.  
2. If the platform exposes mock-location APIs (Android mock provider, developer fake location), set `is_mock_location: true`.  
3. Never trust a client-side “inside radius” alone for committing attendance — the **server** decides. Client-side distance is UX only.  
4. One check-in and one check-out per teacher per calendar day (server-enforced).  
5. Accepted GPS punches appear in the same daily attendance store as fingerprint (`verify_mode = GPS`) and show under My Attendance / admin reports.  
6. **`device_key` must be unique per physical phone** and stable. Do not derive it from something a user can copy between phones (e.g. login token alone). Prefer Android `ANDROID_ID` + app install salt hashed, or a UUID written once to encrypted storage / iOS Keychain.  
7. On `device_mismatch`, do not silently fall back to another account — show the Super Admin unlock message.

---

## 6. Related

- Auth / base path: `docs/TEACHER_MOBILE_API.md`  
- View own attendance history: `docs/TEACHER_MY_ATTENDANCE_API.md`  
- Admin page: `/manageTeacherStaffAttendance` → GPS campus  
