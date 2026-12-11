# Month 2 Retro

## 1. Actual hours spent
Total: 12 hours 
Time log--
Schema: 1 hr
Template: 2 hr
Booking form: 3 hr
Admin pages: 2 hr
Dashboard: 3 hr
Documents: 1 hr


## 2. Effective hourly rate
Rs 35,000 / 12 hours = about Rs 2,917 per hour.
This is before hosting costs. The template was free (MIT licence).

## 3. What I reused, and the time it saved
| Piece | Reused from | From scratch | Took | Saved |
|---|---|---|---|---|
| db.php, config.php, .gitignore | Enquiry Manager | 30 min | 5 min | 25 min |
| Users table, login, logout | Enquiry Manager | 60 min | 15 min | 45 min |
| Bookings list: filters, pagination | enquiries.php | 90 min | 30 min | 60 min |
| Booking page: status steps, audit log | enquiry.php | 90 min | 45 min | 45 min |
| Dashboard with Chart.js | Enquiry Manager dashboard | 60 min | 30 min | 30 min |
| Website design | Start Bootstrap Agency template | 240 min | 90 min | 150 min |
| **Total** | | **570 min** | **215 min** | **355 min (about 6 hours)** |

New work: the booking form with AJAX, the slot limit, the mechanic assignment
rules, and the handover document.

## 4. What I would quote now
With my reusable pieces I would estimate about 10 hours of work. Adding a 25%
buffer for changes and testing gives 12.5 hours. At Rs 3,000 per hour that is
about Rs 37,500, so I would quote Rs 40,000 for the build. Hosting and the
domain are the client's cost and are listed separately. The template was free,
so it adds no cost.

## 5. Three components for a starter kit before Month 3
1. Login and roles kit: users table, login, logout, auth.php and
   password_hash. Every admin project needs it, and it saves about an hour.
2. Database connection kit: db.php, config.php, config.example.php and
   .gitignore. It is the first thing every project needs, and it keeps
   passwords out of Git.
3. Filtered, paginated list with a detail page: filters, search, LIMIT/OFFSET
   pagination, status steps and an audit log. I built it twice (enquiries,
   then bookings) and only the table and column names changed.