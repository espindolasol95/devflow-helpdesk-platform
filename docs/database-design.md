# DevFlow – Database Design

## Collection: users

- \_id
- name
- email
- password
- role
- created_at

## Collection: tickets

- \_id
- title
- description
- status
- priority
- created_by
- assigned_to
- created_at
- updated_at

## Collection: comments

- \_id
- ticket_id
- user_id
- message
- created_at

## Collection: activity_logs

- \_id
- ticket_id
- user_id
- action
- details
- created_at

## Ticket Status

- open
- in_progress
- resolved
- closed

## Ticket Priority

- low
- medium
- high
- critical
