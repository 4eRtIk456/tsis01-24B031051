# Contact Form — Manual MySQL Integration Test

**Date:** 2026-12-06  
**Environment:** Windows 11, local PHP development server, MySQL 8.4  
**Database:** portfolio  
**Table:** contact_messages

## Objective

Verify that the contact form successfully stores a valid synthetic message in the MySQL database and prevents invalid form submissions.

## SQL verification

```sql
SELECT id, name, reply_email, message, created_at
FROM contact_messages
WHERE reply_email = 'test@example.com'
ORDER BY id DESC
LIMIT 5;
```

## Observed database record

| Field | Value |
|---|---|
| id | 1 |
| name | awdw |
| reply_email | test@example.com |
| message | This is a test message for TSIS #01. Contact form and MySQL integration testing. |
| created_at | 2026-12-06 00:22:33 |

MySQL returned one matching row.

## Manual test results

| Scenario | Expected result | Actual result | Status |
|---|---|---|---|
| Valid submission | Message is submitted successfully | Message submitted | PASS |
| Database persistence | Matching record exists in MySQL | One matching record found | PASS |
| Invalid email | Form submission is prevented | Submission prevented | PASS |
| Empty message | Form submission is prevented | Submission prevented | PASS |

## Conclusion

The positive contact-form integration flow was manually verified. The application successfully stored synthetic contact data in MySQL.

Invalid email and empty-message submissions were rejected during manual browser testing.

Server-side validation bypass, CSRF protection and rate limiting require additional security testing.

Only synthetic test data was used. No real visitor information or database credentials are included in this evidence.