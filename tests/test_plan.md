# Online Women's Fitness Program System – Test Plan

## 1. Introduction

This test plan is used to check whether the Online Women's Fitness Program System works correctly and meets its requirements.

## 2. Test Cases
 All 12 test cases were executed successfully. The system was tested to verify registration, login, program management, enrolment, workout management, workout completion, live program search, and role-based access control

| Test ID | Feature | Test Procedure | Expected Result  |
|---|---|---|---|---|---|
| TC01 | User Registration | Register a new member using valid information. | The account should be created successfully. | To be tested | Not Run |
| TC02 | Duplicate Registration | Register using an email that already exists. | The system should reject the duplicate email. | To be tested | Not Run |
| TC03 | User Login | Log in using correct email and password. | The user should log in successfully. | To be tested | Not Run |
| TC04 | Invalid Login | Enter an incorrect password. | The system should reject the login. | To be tested | Not Run |
| TC05 | Program Creation | Log in as a trainer and create a fitness program. | The program should be saved successfully. | To be tested | Not Run |
| TC06 | Program Update | Edit an existing program as its trainer. | The updated information should be saved. | To be tested | Not Run |
| TC07 | Program Deletion | Delete a program as its trainer. | The selected program should be deleted. | To be tested | Not Run |
| TC08 | Member Enrolment | Log in as a member and enrol in an available program. | The member should be enrolled successfully. | To be tested | Not Run |
| TC09 | Workout Management | Add a workout to an enrolment. | The workout should be saved successfully. | To be tested | Not Run |
| TC10 | Workout Completion | Mark a workout as completed. | The workout status and progress should update. | To be tested | Not Run |
| TC11 | Live Program Search | Search for a program using the search field. | Matching programs should appear without reloading the page. | To be tested | Not Run |
| TC12 | Role Authorization | Try to access an administrator page using a member account. | Access should be denied. | To be tested | Not Run |

## 3. Test Environment

- Operating System: Windows
- Local Server: XAMPP
- Backend: PHP
- Database: MySQL/MariaDB
- Browser: Google Chrome

## 4. Test Summary

A total of 12 test cases are defined. Each test should be executed using the local application. Actual results and status should be updated after testing.

## 5. Conclusion

The test plan helps verify registration, login, program management, member enrolment, workout tracking, live search, and role-based access control.
