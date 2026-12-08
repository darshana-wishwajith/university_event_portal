# ER diagram

This diagram is made from the current `uep_db` database (all migrations 01 to 09 applied).
GitHub and the VS Code Markdown preview draw it automatically.

Read a line like `event ||--o{ event_registration` as "one event has many registrations".
`PK` is the primary key and `FK` is a foreign key (a link to another table).

```mermaid
erDiagram
    user_role ||--o{ admin : "user_role_id"
    admin ||--o{ announcement : "created_by"
    sponsorship ||--o{ chat_with_admin : "sponsorship_id"
    admin ||--o{ chat_with_admin : "admin_admin_email"
    user ||--o{ chat_with_admin : "user_email"
    faculty ||--o{ department : "faculty"
    department ||--o{ event : "department_id"
    event_categories ||--o{ event : "category_id"
    event_happening_status ||--o{ event : "event_happening_status"
    event_image ||--o{ event : "event_image_id"
    event_participation_eligibilty ||--o{ event : "event_participation_eligibilty"
    event_payment_status ||--o{ event : "event_payment_status"
    faculty ||--o{ event : "faculty_id"
    approval_status ||--o{ event_feedback : "approval_status"
    event ||--o{ event_feedback : "event"
    user ||--o{ event_feedback : "user"
    event ||--o{ event_registration : "event_event_id"
    user ||--o{ event_registration : "user_email"
    event_registration ||--o{ event_ticket : "ticket_user_id"
    event_registration ||--o{ event_ticket : "ticket_event_id"
    approval_status ||--o{ media_album : "approval_status"
    media_gallery ||--o{ media_album : "media_gallery"
    event ||--o{ media_gallery : "event"
    event ||--o{ payment : "event_id"
    user ||--o{ payment : "user_email"
    sponsorship_request ||--o{ sponsorship : "sponsorship_request"
    event ||--o{ sponsorship : "event_event_id"
    user ||--o{ sponsorship : "user_email"
    approval_status ||--o{ sponsorship_request : "approval_status"
    admin ||--o{ staff_invitation : "invited_by"
    event ||--o{ staff_invitation : "event_id"
    user ||--o{ staff_invitation : "staff_email"
    department ||--o{ user : "department_id"
    faculty ||--o{ user : "faculty_id"
    gender ||--o{ user : "gender_id"
    user_status ||--o{ user : "status_id"
    user_role ||--o{ user : "user_role_id"

    activity_log {
        int activity_id PK
        varchar actor_email
        varchar actor_name
        varchar action
        varchar target
        varchar icon
        datetime created_at
    }
    admin {
        varchar email PK
        varchar name
        varchar organising_unit
        varchar password
        varchar verification_code
        datetime otp_expires_at
        int user_role_id FK
        tinyint is_active
        datetime created_at
    }
    announcement {
        int announcement_id PK
        varchar title
        varchar body
        varchar category
        varchar audience
        tinyint is_draft
        varchar image_path
        varchar created_by FK
        datetime published_at
    }
    approval_status {
        int approval_status_id PK
        varchar approval_status_name
    }
    chat_with_admin {
        varchar user_email FK
        varchar admin_admin_email FK
        int chat_id PK
        int sponsorship_id FK
        varchar sender
        varchar reciver
        varchar message
        datetime datetime
        tinyint is_read
    }
    department {
        int department_id PK
        varchar department_name
        int faculty FK
    }
    event {
        int event_id PK
        varchar event_name
        varchar event_description
        varchar event_time
        varchar end_time
        varchar event_venue
        int event_payment_status FK
        int event_participation_eligibilty FK
        int event_happening_status FK
        int category_id FK
        date event_date
        int event_image_id FK
        int faculty_id FK
        int department_id FK
        int capacity
        date registration_deadline
        decimal ticket_price
        decimal budget_goal
        tinyint is_published
        varchar created_by
        datetime created_at
    }
    event_categories {
        int category_id PK
        varchar category_name
    }
    event_feedback {
        int event_feedback_id PK
        datetime Added_datetime
        varchar feedback_content
        tinyint rating
        varchar visibility
        int Likes
        int Dislikes
        varchar event_feedbackcol
        int approval_status FK
        int event FK
        varchar user FK
    }
    event_happening_status {
        int event_happening_status_id PK
        varchar event_happening_status_name
    }
    event_image {
        int event_image_id PK
        varchar event_image_path
    }
    event_participation_eligibilty {
        int event_participation_eligibilty_id PK
        varchar event_participation_eligibilty_name
    }
    event_payment_status {
        int event_payment_status_id PK
        varchar event_payment_status_name
    }
    event_registration {
        varchar user_email PK,FK
        int event_event_id PK,FK
        date registered_date
        varchar status
        tinyint checked_in
        tinyint reminder_sent
    }
    event_ticket {
        int event_ticket_id PK
        varchar ticket_code
        varchar ticket_user_id FK
        int ticket_event_id FK
        datetime ticket_issued_date_time
        tinyint ticket_validity
    }
    faculty {
        int faculty_id PK
        varchar faculty_name
        varchar short_name
    }
    gender {
        int gender_id PK
        varchar gender_name
    }
    media_album {
        int media_album_id PK
        varchar media_albumcol
        int media_gallery FK
        varchar image_path
        varchar video_path
        varchar uploaded_by
        int approval_status FK
        datetime uploaded_at
    }
    media_gallery {
        int media_gallery_id PK
        int event FK
    }
    notification {
        int notification_id PK
        varchar user_email
        varchar title
        varchar body
        varchar icon
        varchar type
        varchar link
        tinyint is_read
        datetime created_at
    }
    payment {
        int payment_id PK
        varchar receipt_no
        varchar user_email FK
        int event_id FK
        decimal ticket_price
        decimal service_fee
        decimal total
        varchar method
        varchar status
        datetime paid_at
    }
    settings {
        int setting_id PK
        varchar setting_name
        varchar setting_value
    }
    sponsorship {
        varchar user_email FK
        int event_event_id FK
        int sponsorship_id PK
        int sponsorship_request FK
    }
    sponsorship_request {
        int sponsorship_request_id PK
        varchar sponsorship_request_desc
        datetime sponsorship_request_date_time
        int approval_status FK
        decimal amount
        varchar sponsorship_type
        varchar return_request
        varchar attachment_path
        varchar admin_note
        datetime decided_at
    }
    staff_invitation {
        int invitation_id PK
        int event_id FK
        varchar staff_email FK
        varchar invited_by FK
        varchar role
        varchar message
        varchar status
        varchar staff_note
        datetime invited_at
        datetime responded_at
    }
    user {
        varchar email PK
        varchar f_name
        varchar l_name
        varchar organisation
        date dob
        varchar whatsapp_number
        varchar password
        int gender_id FK
        int user_role_id FK
        int faculty_id FK
        int status_id FK
        int verification_code
        datetime otp_expires_at
        int department_id FK
        varchar registration_number
        datetime created_at
        tinyint email_reminders
        tinyint new_event_alerts
    }
    user_role {
        int role_id PK
        varchar role_name
    }
    user_status {
        int user_status_id PK
        varchar user_status_name
    }
```
