# CS2623 — Week 7 COPILOT_NOTES.md

## Exercise 19-01 — Regular Expressions

### Accepted

1. **Email validation:** Used `filter_var($email, FILTER_VALIDATE_EMAIL)` instead of creating a complicated email regex. PHP already provides this validation.

2. **URL validation:** Used `FILTER_VALIDATE_URL` to check website addresses instead of depending entirely on a custom regular expression.

### Improved

3. **Username validation:** Used `/^[a-zA-Z0-9]{3,20}$/` and checked the input length before running the regex. This limits the accepted characters and length.

4. **Phone number validation:** Used a regular expression that accepts common US phone formats, including phone numbers with parentheses and hyphens.

### Rejected

5. **Unvalidated form input:** Rejected directly trusting submitted form values. Used `filter_input()` for reading values and `htmlspecialchars()` when displaying them.

## Exercise 20-01 — Error Handling

### Accepted

6. **PDOException handling:** Used `try/catch` to handle database connection and query errors without crashing the webpage.

7. **Union catch:** Used `catch (PDOException | RuntimeException $e)` to demonstrate PHP 8 handling multiple exception types.

8. **Nullsafe operator:** Used `?->` to prevent method calls on null database objects.

### Improved

9. **File cleanup:** Used `finally` to close the file handle when a file was successfully opened, even if an error occurred afterward.

10. **Error reporting:** Used `error_log()` to record technical error messages while displaying generic, user-friendly messages in the browser.

11. **Custom exceptions:** Created a `DatabaseException` class extending `RuntimeException` and preserved the original PDO exception as the previous exception.

### Rejected

12. **Displaying detailed errors:** Rejected using `die($e->getMessage())` or displaying full exception details because that could reveal sensitive information.

## Testing

I tested both exercises locally using XAMPP.

- Exercise 19-01 successfully validated the submitted form information.
- Exercise 20-01 displayed safe database and file error messages.
- Both exercises opened in the browser.
- The PHP 8 code was tested locally before preparing the Apollo upload.

## Compatibility Note

My local XAMPP installation supports PHP 8 features. The Apollo server previously reported PHP 5.5.12, which does not support some syntax required by this assignment. A compatible deployment will be needed for the older server.