# [Auto Car Service]: Website and Booking Guide

## 1. What you have
You have a public website and a private admin area.
- The website shows your services with prices, your two branches with phone
  numbers and hours, and an online booking form for customers.
- The admin area lets you see every booking, assign it to a mechanic, update
  its status, and see how each branch is doing.

## 2. Addresses
- Website: [LIVE ADDRESS]
- Admin login: [LIVE ADDRESS]/login.php

## 3. Logging in
There are two kinds of accounts:
- Admin (you): can see everything.
- Mechanic: can see only the bookings assigned to them.
Open the login address, type your email and password, and click Login.
When you finish, click Logout at the top right.

## 4. How booking works
- Customers choose a service, a branch, a date and a time slot
  (10:00, 12:00, 2:00 or 4:00).
- Each branch takes at most 3 bookings per time slot.
- Sundays are closed, and bookings open up to 60 days ahead.
- Every new booking starts as "Pending" with no mechanic assigned.

## 5. Daily tasks
### See new bookings
1. Log in and open Bookings (you land there automatically).
2. The newest dates are at the top. New ones show "Pending" and "Unassigned".

### Find a booking
1. On the Bookings page, use the boxes at the top: name or phone, status,
   branch, or date.
2. Click Filter. Use the page numbers at the bottom for more results.

### Confirm a booking and assign a mechanic
1. Click View next to the booking.
2. Under "Assign mechanic", choose a mechanic (only mechanics of that
   branch are shown) and click Assign.
3. Under "Move to", choose Confirmed and click Update status.

### Update a booking
Status order: Pending -> Confirmed -> In Progress -> Done.
A booking can also be Cancelled before the work is done.
1. Open the booking with View.
2. Choose the next status under "Move to" and click Update status.
3. Done and Cancelled bookings are locked and cannot change again.
The page keeps a history of who changed the status and when.

## 6. Seeing how each branch is doing
Click Dashboard in the top bar (admin only). It shows:
- Total bookings, completed bookings and revenue from completed bookings.
- Bookings for each branch.
- Bookings by status.
- Bookings each month, by branch.

## 7. What mechanics can and cannot do
Mechanics see only bookings assigned to them. They can move a confirmed
booking to In Progress and then to Done. They cannot assign, confirm, cancel
or see the dashboard.

## 8. Things you cannot do yourself yet
These are done by the developer, not from the admin area:
- Adding or removing a mechanic, or resetting a password.
- Changing a service, a price or a branch address or phone number.

## 9. If something goes wrong
- Cannot log in: check your email and password, then contact the developer.
- A booking is not showing: clear the filters. Mechanics see only
  bookings assigned to them.
- A customer says the slot is full: that branch already has 3 bookings in that
  time. Ask them to choose another time.

## 10. Contact
[Shiza], [7885944548], [shiza223@gmail.com]