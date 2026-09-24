# Sales High — Solar CRM (AppSheet)

A deploy-ready AppSheet app for a solar EPC/sales business: lead-to-cash CRM,
field-staff **Attendance** (with GPS check-in/out), and an **Expense
Tracker** with an approval workflow — all in one app, one data source.

AppSheet has no "import config" API, so this package gives you the two
things that make setup fast and repeatable:

1. **`SalesHigh_Solar_CRM.xlsx`** — the ready-made data backend: 11 tabs,
   correct headers, sample rows (so AppSheet auto-detects column types
   correctly), and dropdown validation on every enum column.
2. This guide — the exact settings to punch into the AppSheet editor,
   table by table, so the app matches the data model below.

`schema/*.csv` holds the same 11 tables as plain CSV, one file per tab, for
easy diffing/version control.

---

## 1. Data model at a glance

| Tab | Purpose | Key column |
|---|---|---|
| `Employees` | Staff directory (roles, reporting line, territory) | `Employee_ID` |
| `Leads` | Top-of-funnel enquiries through to Won/Lost | `Lead_ID` |
| `Quotations` | Priced proposals sent against a lead | `Quotation_ID` |
| `Customers` | Won leads, converted to paying customers | `Customer_ID` |
| `Projects` | Installation pipeline (survey → commissioning) | `Project_ID` |
| `Payments` | Money received against a customer/project | `Payment_ID` |
| `Products_Inventory` | Panels/inverters/BOS stock and pricing | `Product_ID` |
| `Attendance` | Daily check-in/out with GPS, per employee | `Attendance_ID` |
| `Leave_Requests` | Leave applications and approval | `Leave_ID` |
| `Expenses` | Field expense claims and approval | `Expense_ID` |
| `Users` | Maps login email → employee → app role (security) | `User_Email` |

Relationships: `Leads.Assigned_To → Employees`, `Quotations.Lead_ID →
Leads`, `Customers.Lead_ID → Leads`, `Projects.Customer_ID → Customers`,
`Payments.Customer_ID/Project_ID`, `Attendance.Employee_ID →
Employees`, `Expenses.Employee_ID → Employees`, `Users.Employee_ID →
Employees`.

---

## 2. The data source is already live

This has been done for you: the workbook is uploaded and converted to a
native Google Sheet in your Drive (siddhartha.rathi@saleshigh.in), with all
11 tabs, headers, sample rows and dropdown validations intact.

**Sheet: https://docs.google.com/spreadsheets/d/17qrgzsmsotLmDe1XASwXSlW4cp2J0Q2B3HQ6CfN4weQ/edit**

Share it (Editor access) with anyone else who will manage data directly.
If you'd rather work from your own copy, use *File → Make a copy* — the
rest of this guide applies either way.

## 3. Create the app

1. Go to **appsheet.com → Create → App → Start with your own data**.
2. Pick the **"Sales High Solar - CRM Data"** sheet linked above. AppSheet
   will import all 11 tabs as tables in one shot.
3. App name: **"Sales High Solar CRM"**. Pick the solar/orange theme color
   (`#FF7A00`, matching the workbook header color) under **Info → Branding**.

## 4. Per-table configuration

For every table below: open **Data → Tables → [table] → Columns** and set
these. Anything not listed, leave at AppSheet's auto-detected default.

### Employees
- `Employee_ID`: key, Text.
- `Role`: Enum (values already in the sheet's dropdown).
- `Reporting_Manager_ID`: type **Ref** → table `Employees`.
- `Email`: type **Email**.
- `Phone`: type **Phone**.
- `Photo`: type **Image**.
- Label column: `Full_Name`.

### Leads
- `Lead_ID`: key. Initial value formula: `CONCATENATE("LEAD-", TEXT(TODAY(),"YYMMDD"), "-", RIGHT(UNIQUEID(),4))`
- `Assigned_To`: **Ref** → `Employees`.
- `Lead_Status`: Enum. Add **Show_If** on `Lost_Reason` = `[Lead_Status] = "Lost"`.
- `Estimated_System_Size_kW`, `Monthly_Electricity_Bill`: type **Decimal / Price**.
- `Next_Follow_Up_Date`: **Date**.
- Label column: `Customer_Name`.
- Add a **virtual column** `Days_Since_Created` = `TODAY() - [Date_Created]` (App formula) for aging reports.

### Quotations
- `Lead_ID`: **Ref** → `Leads`.
- `Total_Amount`, `Subsidy_Amount`: **Price**.
- Add virtual column `Net_Amount` = `[Total_Amount] - [Subsidy_Amount]` (Price, App formula).
- `Prepared_By`: **Ref** → `Employees`.

### Customers
- `Lead_ID`: **Ref** → `Leads`.
- `Account_Manager`: **Ref** → `Employees`.
- `Contract_Value`: **Price**.
- Add a **Related** view: Customers detail view shows related `Projects` and `Payments`.

### Projects
- `Customer_ID`: **Ref** → `Customers`.
- `Assigned_Engineer`: **Ref** → `Employees`.
- `Project_Stage`: Enum, drive the Kanban-style deck view (below) off this column.
- `Percent_Complete`: **Progress** or Decimal 0–100.
- `Site_Photos`: **Image** (switch to a list-type column if you want multiple photos — see §7 note).

### Payments
- `Customer_ID`: **Ref** → `Customers`. `Project_ID`: **Ref** → `Projects`.
- `Amount`: **Price**. `Received_By`: **Ref** → `Employees`.

### Products_Inventory
- `Unit_Cost`, `Unit_Price`: **Price**.
- Add virtual column `Low_Stock` = `[Stock_Quantity] <= [Reorder_Level]` (Yes/No, App formula) — used by the low-stock bot in §8.

### Attendance
- `Attendance_ID`: key. Initial value: `CONCATENATE([Employee_ID], "_", TEXT(TODAY(),"YYYYMMDD"))`.
- `Employee_ID`: **Ref** → `Employees`. Initial value `USEREMAIL()`-matched (see §6 action) or set by the app formula `ANY(SELECT(Employees[Employee_ID], [Email]=USEREMAIL()))`.
- `Check_In_Time`, `Check_Out_Time`: **DateTime**.
- `Check_In_Location`, `Check_Out_Location`: **LatLong**, initial value `HERE()`.
- `Status`, `Work_Type`: Enum.
- Add virtual column `Total_Hours` = `IF(AND(ISNOTBLANK([Check_In_Time]),ISNOTBLANK([Check_Out_Time])),ROUND(([Check_Out_Time]-[Check_In_Time])*24,2),0)` (Decimal, App formula).
- Add a **table-level constraint**: at most one row per `Employee_ID` + `Date` — set `Attendance_ID` as the sole key (its formula already encodes that) so a duplicate check-in for the same day overwrites rather than duplicates.

### Leave_Requests
- `Employee_ID`: **Ref** → `Employees`. `Approved_By`: **Ref** → `Employees`.
- Add virtual column `No_of_Days` = `([To_Date]-[From_Date])+1` (Decimal, App formula).

### Expenses
- `Expense_ID`: key. Initial value: `CONCATENATE("EXP-", TEXT(TODAY(),"YYMMDD"), "-", RIGHT(UNIQUEID(),4))`.
- `Employee_ID`: **Ref** → `Employees`, initial value formula as in Attendance.
- `Amount`: **Price**. `Receipt_Photo`: **Image**.
- `Status`: Enum. Show `Rejection_Reason` only `Show_If [Status]="Rejected"`.
- `Approved_By`: **Ref** → `Employees`, **Editable_If** `FALSE` for the Sales Executive role (set only via the Approve/Reject action, §7).

### Users
- `User_Email`: key, **Email**, initial value `USEREMAIL()`.
- `Employee_ID`: **Ref** → `Employees`.
- This table exists purely to drive security (§9) — most staff never open it directly; set its **"Show on views"** off if you don't want it in the nav.

---

## 5. Views to build

Under **UX → Views**, delete the auto-generated ones you don't need and add:

| View | Table | Type | Notes |
|---|---|---|---|
| **My Day** | Attendance | Table, filtered `[Employee_ID]=CurrentUserEmployee()` | Landing view for Sales Executive/Engineer roles |
| **Leads Pipeline** | Leads | Deck, grouped by `Lead_Status` | Drag-style pipeline; sort by `Next_Follow_Up_Date` |
| **Map View** | Leads or Projects | Map | Uses `Address`/site location, great for planning field visits |
| **Attendance Log** | Attendance | Calendar or Table | Manager-only, all employees |
| **Expense Inbox** | Expenses | Table, filtered `[Status]="Submitted"` | Manager/Admin approval queue |
| **My Expenses** | Expenses | Deck, filtered `[Employee_ID]=CurrentUserEmployee()` | Executive's own claims |
| **Dashboard** | — | Dashboard (mixed) | Tiles: open leads count, this-month revenue (sum Payments), pending expense approvals, today's attendance %, low-stock items |
| **Projects Board** | Projects | Deck, grouped by `Project_Stage` | Installation pipeline Kanban |

`CurrentUserEmployee()` = suggested app-level **format** for a formula you
define once (App → Formulas or a top-level expression):
`ANY(SELECT(Employees[Employee_ID], [Email]=USEREMAIL()))` — reuse it in
every "my records" filter and in default values above.

---

## 6. Actions

Create these under **Behavior → Actions**:

- **Check In** (Attendance table, "add a new row to this table" style):
  sets `Employee_ID` = current user's employee, `Check_In_Time` = `NOW()`,
  `Check_In_Location` = `HERE()`, `Status`="Present". Trigger from a big
  button on the **My Day** view.
- **Check Out**: edits today's Attendance row, sets `Check_Out_Time` =
  `NOW()`, `Check_Out_Location` = `HERE()`. `Show_If`:
  `AND(ISBLANK([Check_Out_Time]), NOT(ISBLANK([Check_In_Time])))`.
- **Submit Expense**: sets `Status`="Submitted" on the Expenses row (from
  "Draft"). Grouped action: Save + Submit.
- **Approve Expense** / **Reject Expense**: set `Status`, `Approved_By` =
  current user's employee, `Approval_Date` = `TODAY()`. Restrict visibility
  to Manager/Admin roles (`Show_If`: role check, §9).
- **Convert Lead to Customer**: composite action on Leads — sets
  `Lead_Status`="Won", then "add a row to Customers" pre-filling
  `Customer_Name`, `Phone`, `Email`, `Lead_ID` from the lead. `Show_If`
  `[Lead_Status]<>"Won"`.
- **Call / WhatsApp / Navigate**: standard AppSheet Phone/LatLong actions
  on `Phone` and `Address`/`Site` columns — one tap for field reps.

---

## 7. Automations (Bots)

Under **Automation → Bots**, event = table changed / row added:

1. **New Lead Alert** — Leads, on Add → push notification + email to the
   `Assigned_To` employee's email.
2. **Follow-up Reminder** — scheduled daily 8 AM → find Leads where
   `Next_Follow_Up_Date = TODAY()` → notify `Assigned_To`.
3. **Expense Submitted** — Expenses, on `Status` change to "Submitted" →
   notify the employee's manager (via `Employees.Reporting_Manager_ID`).
4. **Expense Decision** — Expenses, on `Status` change to
   "Approved"/"Rejected" → notify the claimant.
5. **Attendance Reminder** — scheduled 10 AM weekdays → notify any active
   employee with no Attendance row for `TODAY()`.
6. **Low Stock Alert** — Products_Inventory, on any change, condition
   `[Low_Stock]=TRUE` → email/notify Admin.
7. **Payment Received Receipt** — Payments, on Add → email the customer a
   thank-you/receipt using a template.

(Scheduled bots and multi-step bots need an AppSheet **Core** plan or
above — see §10.)

---

## 8. Format rules (visual status)

Under **UX → Format Rules**, color the row/cell by status — quick to set
up, big usability win for a field team:

- Leads: green row if `Lead_Status`="Won", red if "Lost", amber if
  `Next_Follow_Up_Date <= TODAY()`.
- Expenses: amber "Submitted", green "Approved", red "Rejected".
- Attendance: red if `Status`="Absent", grey if "On Leave"/"Week Off".
- Products_Inventory: red text if `Low_Stock`=TRUE.

---

## 9. Security & roles

1. Go to **Security → Require sign-in** → turn ON (uses each user's Google
   login as `USEREMAIL()`).
2. Add a table-level **Security Filter** on every table except `Users` so
   the app never even downloads rows a user shouldn't see, e.g. on
   `Expenses`:
   `OR( LOOKUP(USEREMAIL(),"Users","User_Email","App_Role") <> "Executive", [Employee_ID] = CurrentUserEmployee() )`
   — Admin/Manager see everything, an Executive sees only their own rows.
   Apply the same pattern to `Attendance` and `Leave_Requests`.
3. Keep `Leads`/`Projects` visible to all Sales roles (territory-based
   filtering is a good v2: filter on `Employees.Territory` matching the
   lead's `City`).
4. Add every real user's email as a row in `Users` with the right
   `App_Role` before you invite them (Manage → Users in AppSheet, matching
   emails to this table).
5. Lock down the **Approve/Reject Expense** and **bulk-edit** actions to
   Admin/Manager via the same `LOOKUP(...,"App_Role")` check in each
   action's `Show_If`.

---

## 10. Deploy checklist

- [ ] Sheet uploaded to Drive, converted to Google Sheets, shared with the
      app's owner account.
- [ ] App created from the sheet; all 11 tables detected.
- [ ] Column types/Refs/Enums set per §4.
- [ ] Virtual columns added per §4 (Net_Amount, Total_Hours, No_of_Days, Low_Stock).
- [ ] Views built per §5; nav bar limited to the ones each role needs.
- [ ] Actions wired per §6 (Check In/Out especially — test GPS capture on
      a real phone, not just the browser preview).
- [ ] Bots enabled per §7 (needs Core plan for scheduled/multi-step bots).
- [ ] Format rules applied per §8.
- [ ] Sign-in required; security filters + `Users` table populated per §9.
- [ ] **Manage → Users**: invite every employee by email (must match a row
      in `Users`/`Employees`).
- [ ] **Manage → Deploy**: run the pre-deployment checklist AppSheet
      surfaces, fix any flagged issues, then click **Deploy** to go from
      "prototype" to a fully licensed, production app.
- [ ] Test on one Android and one iOS device: install via the AppSheet
      player link or "Add to Home Screen" (PWA) so field staff get a
      one-tap icon.

## 11. Suggested next iterations (not built yet — ask if you want these)

- Digital signature capture on installation completion (Projects).
- Subsidy/PM Surya Ghar tracking sub-table for residential leads.
- Commission calculation for sales executives based on `Payments`.
- WhatsApp Business API integration for automated customer updates.
