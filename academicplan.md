tek Skools — Academic Management End-to-End Plan
Agreed model: Admin configures & controls. Teachers operate. One backend, two portals. Shared domains, different permissions. Finance stays untouched except read-only fee-clearance checks.

Guiding rules
Reuse existing years, terms, classes, streams, students, enrollments, promotion, invoices.
Do not put config screens in Teachers Portal.
Teachers only see assigned class/subject/stream.
Publish, promotion execution, report settings, national exam registry → Admin-primary.
Moderation / report generate → permission-gated, not all teachers.
Ship a working marks → approve → report-card path before deep CBC polish.
Every new table: school_id + tenant scope; audit important academic changes.
Stage 0 — Foundations (do first)
Goal: Portals and roles exist so every later screen lands correctly.

Work	Detail
Role model
Add teacher to users.role (keep superadmin, admin, accountant)
Optional flags
is_headteacher, can_moderate, can_publish_reports (or class-teacher link)
Teacher profile
teachers table linked to users + school (TSC no., phone, status)
Layouts
Keep existing Admin layout; add Teachers Portal layout + nav
Route groups
/admin/academic/... and /teacher/... with role: middleware
Admin nav
New Academic section (setup modules only)
Teacher nav
Full Teachers Portal shell with empty/placeholder-free “coming soon” only if a stage isn’t built yet — prefer hiding unfinished items
Accountant
Finance only — no academic config, no marks
Fix debt
AcademicYear → Schools; Term → StudentEnrollment; Stream SchoolScope
Exit: Admin and Teacher can log in to different shells; accountant unchanged.

Stage 1 — Academic Setup (Admin)
Goal: School academic calendar and structure (mostly already exists).

Module	Action
Academic years
Reuse; add activation/closure rules (one current year)
Terms
Reuse; term dates, active term
Calendar / deadlines
New: key dates (opening, closing, exam windows, report deadlines)
Classes & streams
Reuse; no duplicate CRUD
Exit: Admin can set current year/term and calendar deadlines.

Stage 2 — Teachers & Subject Allocation (Admin)
Goal: Who teaches what.

Module	Action
Teacher Management
CRUD teachers, link user account, activate/deactivate
Subjects / learning areas
Create subjects; flag compulsory/optional; curriculum type (CBC / traditional)
Class–subject allocation
Which subjects run in which class/stream
Teacher–subject assignment
Teacher ↔ subject ↔ class ↔ stream ↔ year/term
Class teacher assignment
One class teacher per class/stream (drives comments & optional moderation)
Subject max marks
Per subject (and optionally per exam type)
Exit: Teacher login shows “My Classes & Subjects” from real assignments.

Stage 3 — Examination Configuration (Admin)
Goal: Admin creates the assessment framework.

Module	Action
Exam types
Opening, midterm, end-term, CA, custom
Grading schemes
Configurable boundaries; CBC levels separate; rankings opt-in per scheme
Assessment weighting
e.g. CA 30% + end-term 70% (per class/year as needed)
Examination instances
Name, year, term, type, classes/streams, subjects, dates, deadlines, status
Statuses
Draft → Open → Closed → Under moderation → Approved → Locked → Published
Exit: Admin can open an exam for specific classes/subjects; teachers see only assigned ones.

Stage 4 — Marks Entry (Teachers) + Moderation (gated)
Goal: Core academic workflow (definition of done path).

Teachers
Select assigned class → subject → exam
Learner register from active StudentEnrollment
Bulk / spreadsheet-style entry (Livewire recommended)
Distinct values: mark / absent / exempt / missing (never collapse these)
Draft save → Submit
Completion indicator; list learners without marks
Server rules
Max-mark validation
Teacher assignment check
Duplicate submit prevention
Audit trail (activitylog)
Transactions on submit
Moderation
Actor	Allowed
Subject teacher
Draft, submit
Class teacher / can_moderate
Under review, return for correction
Admin / headteacher
Approve, lock, publish, reopen (with reason)
Statuses: Draft → Submitted → Under review → Returned → Approved → Locked → Published.

Exit: Marks go from teacher submit to admin publish without hacks.

Stage 5 — Grading & Analysis
Goal: Configurable calculation, not hardcoded grades.

Work	Detail
Apply grading scheme
Letter/points or CBC level from configured bands
Weighted totals
From assessment weights
Means
Subject mean, class mean
Analysis views
By subject, by class; missing-marks report
Learner history
Term-to-term from stored results (promotion-safe)
Rankings
Only when scheme enables them; never auto on CBC-only
Admin: full school analysis. Teacher: assigned scope only.

Exit: Approved results show grades/levels and means correctly.

Stage 6 — Report Cards
Goal: Publishable learner reports with optional fee policy.

Admin — Report Card Settings
Templates, branding, sections
Traditional vs CBC presentation
Signature areas
Fee-clearance policy: off / warn / block download / block publish (never hardcoded)
Publication controls
Teachers
Subject teacher comments
Class teacher comments
View drafts for assigned classes
Generation
Preview, individual PDF, bulk PDF (DomPDF already installed)
History / reprint of published versions
Clearance reads existing Invoice balances via enrollment
Exit: Admin publishes a report; PDF reflects marks, grades/CBC, comments, attendance summary placeholder/totals, next-term date.

Stage 7 — Academic Dashboard (both portals)
Admin dashboard
Current year/term, open exams, marks-entry progress, pending submissions, moderation queue, published reports, class/subject performance, learners needing support.

Teacher dashboard
My classes, pending marks entry, returned scripts, upcoming deadlines, attendance shortcuts.

Exit: Each role sees actionable queues, not vanity charts.

Stage 8 — Attendance
Portal	Work
Admin
Attendance Settings (sessions, required days, late rules)
Teacher
Daily register for assigned classes; present / absent / late / excused
Reports
Term attendance summary for report cards
Exit: Report card can show real attendance totals (even if rules stay simple).

Stage 9 — CBC Curriculum (Admin setup → Teacher capture)
Build after the marks/report path works so CBC doesn’t block production use.

Admin — CBC Curriculum Setup
Learning areas by grade, strands/sub-strands, SLOs, competencies, values, PCIs, activities, rubrics, performance levels.

Teachers — CBC Assessment
Observations, competency tracking, portfolio/evidence, learning-area progress — not forced into marks-only report layout.

Exit: CBC learners get competency-style reporting; traditional classes keep marks/grades.

Stage 10 — Promotion & lifecycle (Admin-primary)
Work	Detail
Reuse
Existing PromotionService, enrollments, histories
Policy
Admin configures/approves progression rules
Teachers
Optional recommend promote/repeat (no execute)
Transfers
Class/stream transfer with history preserved
Invariant
Promotion never deletes exam/CBC/report history
Exit: New year/class placement works; old results remain queryable.

Stage 11 — National examination records (Admin-primary)
Separate from internal exams:

KPSEA, KJSEA, KCSE candidate details, refs, subject results, history
No KNEC API claims
Teachers: limited view/input only if explicitly permitted
Stage 12 — Parent / Learner portal (thin third surface)
Role(s): parent / learner (or guardian link via student)
View/download published reports only
CBC progress & attendance summary if published
Never expose drafts, moderation, or unpublished marks
Can follow after Stage 6 if schools need staff workflow first.

Suggested build sequence (calendar order)

0 Foundations (roles, portals, nav, teacher profile)
1 Academic Setup polish + calendar
2 Teachers + subjects + allocations
3 Exam configuration + grading schemes
4 Marks entry + moderation workflow     ← critical path
5 Grading calculations + analysis
6 Report cards + fee-clearance policy   ← definition of done
7 Academic dashboards
8 Attendance settings + capture
9 CBC setup + teacher assessment
10 Promotion policy hooks + transfers
11 National exam records
12 Parent/learner published access
Definition of done hit after Stage 6. Stages 7–12 deepen the product without blocking go-live of the core loop.

Final navigation (locked)
ADMIN PORTAL
Academic Setup
Teacher Management
Subjects & Class Allocation
CBC Curriculum Setup
Examination Configuration
Report Card Settings
Attendance Settings
Academic Promotion
National Examination Records
(existing finance/users unchanged)
TEACHERS PORTAL
Dashboard
My Classes & Subjects
CBC Assessment
Examinations & Assessments
Marks Entry
Moderation & Approval (if permitted)
Grading & Performance
Report Cards (comments; generate/publish if permitted)
Attendance
Academic History
National Examinations (limited)
Testing gates (per stage)
After each stage, verify before moving on:

School isolation (school_id)
Role gates (admin vs teacher vs accountant)
Teacher assignment scoping
Finance still: invoices, payments, promotion fee carry-forward
No destructive history loss on promotion
Full workflow test (your original 20 items) after Stage 6, then again after Stage 9 and 12.

Delivery checklist at completion
Modules completed vs deferred
Existing functionality reused
Migrations added
Routes & roles added
Tests run + results
Outstanding issues
Immediate next step
In Agent mode, start Stage 0 → Stage 2, then 3 → 6 without pausing for CBC. That delivers: configure academics → teachers enter marks → moderate/approve → generate/publish report cards.

If you want implementation started, switch to Agent mode and say: “Implement Stage 0 through Stage 6.”