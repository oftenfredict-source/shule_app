# Parent Fees Summary — Mobile API

Web UI: `http://{HOST}/parentFeesSummary`  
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
1. GET /fees-summary
      → academic_years[] + summary[] (one card per child: tuition_fees, other_fees, total)

2. Switch academic year:
   GET /fees-summary?academic_yearID=26   (or ?year=2026)

3. Request control number (if missing):
   POST /students/{studentID}/control-number
```

---

## 2. Fees Summary

`GET /fees-summary`

Optional query:
- `academic_yearID` — from `data.academic_years[].academic_yearID`
- `year` — calendar year fallback (e.g. `2026`)

**200**

```json
{
  "success": true,
  "message": "Fees summary retrieved successfully",
  "data": {
    "academic_years": [
      {
        "academic_yearID": 26,
        "label": "2026",
        "calendar_year": 2026,
        "is_selected": true
      }
    ],
    "filters": {
      "academic_yearID": 26,
      "year": 2026,
      "label": "2026"
    },
    "summary": [
      {
        "studentID": 8606,
        "student_name": "Christina Okello",
        "admission_number": "ADM261201130816002",
        "photo": null,
        "class": "FORM ONE",
        "tuition_fees": {
          "required": 830000,
          "paid": 510000,
          "balance": 320000,
          "control_number": "991808606001",
          "status": "Incomplete Payment",
          "allow_partial_payment": true,
          "installments": [
            {
              "installmentID": 353,
              "installment_name": "Term 1",
              "installment_type": "Term",
              "amount": 200000
            }
          ]
        },
        "other_fees": {
          "required": 50000,
          "paid": 50000,
          "balance": 0,
          "control_number": "991808606002",
          "status": "Paid",
          "allow_partial_payment": true,
          "installments": [],
          "other_fees_details": []
        },
        "total": {
          "required": 880000,
          "paid": 560000,
          "balance": 320000
        }
      }
    ]
  }
}
```

Status values: `Paid` · `Incomplete Payment` · `Pending` · `No Payment`.

---

## 3. Request Control Number

`POST /students/{studentID}/control-number`

Use when `control_number` is `null` and the parent taps to request a payment control number.

---

## 4. cURL

```bash
# Default (current academic year)
curl -s "http://192.168.100.113:5000/api/v1/parent/fees-summary" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"

# Specific academic year
curl -s "http://192.168.100.113:5000/api/v1/parent/fees-summary?academic_yearID=26" \
  -H "Authorization: Bearer TOKEN" -H "Accept: application/json"
```
