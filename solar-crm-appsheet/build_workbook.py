#!/usr/bin/env python3
"""
Builds SalesHigh_Solar_CRM.xlsx — the multi-tab data backend for the
Sales High Solar CRM AppSheet app (CRM + Attendance + Expenses).

Upload this workbook to Google Drive (auto-converts to Google Sheets),
then in AppSheet: Create > App > Start with your own data > pick this Sheet.
See README.md for full app configuration steps.
"""
import openpyxl
from openpyxl.styles import Font, PatternFill, Alignment
from openpyxl.worksheet.datavalidation import DataValidation
from openpyxl.utils import get_column_letter

HEADER_FILL = PatternFill(start_color="FF7A00", end_color="FF7A00", fill_type="solid")
HEADER_FONT = Font(bold=True, color="FFFFFF", size=11)
KEY_FILL = PatternFill(start_color="FFE8CC", end_color="FFE8CC", fill_type="solid")

wb = openpyxl.Workbook()
wb.remove(wb.active)

def add_sheet(name, columns, rows, enum_cols=None, key_col=0):
    """columns: list of header names. rows: list of tuples. enum_cols: {col_idx: [options]}"""
    ws = wb.create_sheet(name)
    enum_cols = enum_cols or {}
    ws.append(columns)
    for c in range(1, len(columns) + 1):
        cell = ws.cell(row=1, column=c)
        cell.font = HEADER_FONT
        cell.fill = HEADER_FILL
        cell.alignment = Alignment(horizontal="center", vertical="center", wrap_text=True)
    ws.freeze_panes = "A2"
    for r in rows:
        ws.append(r)
    # column widths
    for c, col_name in enumerate(columns, start=1):
        max_len = len(col_name)
        for r in rows:
            v = r[c - 1] if c - 1 < len(r) else ""
            max_len = max(max_len, len(str(v)) if v is not None else 0)
        ws.column_dimensions[get_column_letter(c)].width = min(max(max_len + 3, 12), 42)
    # key column highlight
    for r in range(2, len(rows) + 2):
        ws.cell(row=r, column=key_col + 1).fill = KEY_FILL
    # data validation dropdowns (apply to next 500 rows for future entries)
    for col_idx, options in enum_cols.items():
        formula = '"' + ",".join(options) + '"'
        dv = DataValidation(type="list", formula1=formula, allow_blank=True, showDropDown=False)
        dv.error = "Please choose an item from the list."
        dv.errorTitle = "Invalid entry"
        col_letter = get_column_letter(col_idx + 1)
        dv.add(f"{col_letter}2:{col_letter}500")
        ws.add_data_validation(dv)
    return ws

# ---------------------------------------------------------------- Employees
add_sheet(
    "Employees",
    ["Employee_ID", "Full_Name", "Role", "Email", "Phone", "Reporting_Manager_ID",
     "Territory", "Date_of_Joining", "Status", "Base_Location", "Photo"],
    [
        ("EMP001", "Rohit Sharma", "Admin", "rohit.sharma@saleshigh.in", "9876500001",
         "", "Head Office", "2022-01-10", "Active", "Pune, MH", ""),
        ("EMP002", "Anita Verma", "Sales Manager", "anita.verma@saleshigh.in", "9876500002",
         "EMP001", "West Zone", "2022-03-15", "Active", "Pune, MH", ""),
        ("EMP003", "Vikram Singh", "Sales Executive", "vikram.singh@saleshigh.in", "9876500003",
         "EMP002", "Pune City", "2023-02-01", "Active", "Pune, MH", ""),
        ("EMP004", "Priya Nair", "Sales Executive", "priya.nair@saleshigh.in", "9876500004",
         "EMP002", "Mumbai", "2023-06-20", "Active", "Mumbai, MH", ""),
        ("EMP005", "Suresh Patil", "Site Engineer", "suresh.patil@saleshigh.in", "9876500005",
         "EMP001", "West Zone", "2022-11-05", "Active", "Pune, MH", ""),
    ],
    enum_cols={2: ["Admin", "Sales Manager", "Sales Executive", "Site Engineer", "Accountant"],
               8: ["Active", "Inactive"]},
    key_col=0,
)

# ---------------------------------------------------------------- Leads
add_sheet(
    "Leads",
    ["Lead_ID", "Date_Created", "Customer_Name", "Phone", "Email", "Address", "City",
     "Lead_Source", "Property_Type", "Estimated_System_Size_kW", "Monthly_Electricity_Bill",
     "Lead_Status", "Assigned_To", "Next_Follow_Up_Date", "Lost_Reason", "Notes"],
    [
        ("LEAD-250901-0001", "2025-09-01", "Deepak Joshi", "9822011111", "deepak.joshi@gmail.com",
         "12 FC Road", "Pune", "Referral", "Residential", 5, 4500, "Site Visit Scheduled",
         "EMP003", "2025-09-26", "", "Interested in rooftop, wants subsidy details"),
        ("LEAD-250903-0002", "2025-09-03", "Meera Textiles Pvt Ltd", "9822022222",
         "accounts@meeratextiles.com", "MIDC Bhosari", "Pune", "Exhibition", "Commercial",
         50, 180000, "Quotation Sent", "EMP003", "2025-09-27", "", "Factory rooftop, needs net metering"),
        ("LEAD-250905-0003", "2025-09-05", "Sanjay Kulkarni", "9822033333", "sanjayk@gmail.com",
         "Kothrud", "Pune", "Website", "Residential", 3, 2800, "New", "EMP003",
         "2025-09-25", "", "Filled contact form on website"),
        ("LEAD-250820-0004", "2025-08-20", "Farhan Sheikh", "9822044444", "farhan@gmail.com",
         "Andheri West", "Mumbai", "Cold Call", "Residential", 4, 3600, "Lost", "EMP004",
         "", "Price", "Chose a cheaper local vendor"),
    ],
    enum_cols={7: ["Referral", "Website", "Walk-in", "Cold Call", "Exhibition", "Social Media", "Field Marketing"],
               8: ["Residential", "Commercial", "Industrial", "Agricultural"],
               11: ["New", "Contacted", "Site Visit Scheduled", "Quotation Sent", "Negotiation", "Won", "Lost"],
               14: ["Price", "Competitor", "Not Interested", "No Budget", "Other"]},
    key_col=0,
)

# ---------------------------------------------------------------- Quotations
add_sheet(
    "Quotations",
    ["Quotation_ID", "Lead_ID", "Date", "System_Size_kW", "Panel_Type", "Inverter_Type",
     "Total_Amount", "Subsidy_Amount", "Validity_Date", "Status", "Prepared_By"],
    [
        ("QUO-0001", "LEAD-250903-0002", "2025-09-06", 50, "Mono PERC", "String",
         2250000, 0, "2025-10-06", "Sent", "EMP003"),
        ("QUO-0002", "LEAD-250901-0001", "2025-09-04", 5, "Mono PERC", "String",
         275000, 78000, "2025-10-04", "Draft", "EMP003"),
    ],
    enum_cols={4: ["Mono PERC", "Bifacial", "Polycrystalline"],
               5: ["String", "Micro", "Hybrid"],
               9: ["Draft", "Sent", "Accepted", "Rejected", "Expired"]},
    key_col=0,
)

# ---------------------------------------------------------------- Customers
add_sheet(
    "Customers",
    ["Customer_ID", "Lead_ID", "Customer_Name", "Phone", "Email", "Installation_Address",
     "City", "State", "Pincode", "System_Size_kW", "Contract_Value", "Onboarding_Date",
     "Account_Manager"],
    [
        ("CUST-0001", "LEAD-250601-0090", "Ramesh Agro Industries", "9822055555",
         "ramesh.agro@gmail.com", "Chakan MIDC", "Pune", "Maharashtra", "410501", 100,
         4200000, "2025-07-15", "EMP002"),
    ],
    key_col=0,
)

# ---------------------------------------------------------------- Projects
add_sheet(
    "Projects",
    ["Project_ID", "Customer_ID", "Project_Stage", "Site_Survey_Date", "Installation_Start_Date",
     "Installation_End_Date", "Commissioning_Date", "System_Size_kW", "Panel_Brand",
     "Inverter_Brand", "Assigned_Engineer", "Percent_Complete", "Site_Photos", "Notes"],
    [
        ("PRJ-0001", "CUST-0001", "Installation", "2025-07-20", "2025-09-10", "",
         "", 100, "Waaree", "Growatt", "EMP005", 60, "", "Structure done, panel mounting in progress"),
    ],
    enum_cols={2: ["Site Survey", "Design & Engineering", "Permitting", "Material Dispatch",
                   "Installation", "Inspection", "Grid Connection/Net Metering",
                   "Commissioned", "On Hold"]},
    key_col=0,
)

# ---------------------------------------------------------------- Payments
add_sheet(
    "Payments",
    ["Payment_ID", "Customer_ID", "Project_ID", "Payment_Date", "Amount", "Payment_Stage",
     "Mode", "Reference_No", "Received_By"],
    [
        ("PAY-0001", "CUST-0001", "PRJ-0001", "2025-07-16", 1260000, "Booking Advance",
         "Bank Transfer", "NEFT23890123", "EMP002"),
    ],
    enum_cols={5: ["Booking Advance", "Material Advance", "Pre-Installation",
                   "Post-Installation", "Final/Subsidy Adjustment"],
               6: ["Cash", "Bank Transfer", "UPI", "Cheque", "Loan Disbursement"]},
    key_col=0,
)

# ---------------------------------------------------------------- Products_Inventory
add_sheet(
    "Products_Inventory",
    ["Product_ID", "Product_Name", "Category", "Brand", "Unit", "Stock_Quantity",
     "Unit_Cost", "Unit_Price", "Reorder_Level", "Warehouse_Location"],
    [
        ("PRD-0001", "540W Mono PERC Panel", "Solar Panel", "Waaree", "Piece", 240,
         9500, 12000, 40, "Pune Warehouse"),
        ("PRD-0002", "5kW String Inverter", "Inverter", "Growatt", "Piece", 18,
         38000, 46000, 5, "Pune Warehouse"),
        ("PRD-0003", "Aluminium Mounting Rail (3m)", "Mounting Structure", "Generic", "Piece",
         150, 850, 1100, 30, "Pune Warehouse"),
    ],
    enum_cols={2: ["Solar Panel", "Inverter", "Battery", "Mounting Structure", "Cable",
                   "Meter", "Other"],
               4: ["Piece", "Meter", "Set"]},
    key_col=0,
)

# ---------------------------------------------------------------- Attendance
add_sheet(
    "Attendance",
    ["Attendance_ID", "Employee_ID", "Date", "Check_In_Time", "Check_In_Location",
     "Check_Out_Time", "Check_Out_Location", "Status", "Work_Type", "Site_or_Client_Visited",
     "Remarks"],
    [
        ("EMP003_20250922", "EMP003", "2025-09-22", "2025-09-22 09:32:00", "18.5204,73.8567",
         "2025-09-22 18:05:00", "18.5204,73.8567", "Present", "Field Visit",
         "Deepak Joshi site visit", ""),
        ("EMP004_20250922", "EMP004", "2025-09-22", "2025-09-22 10:05:00", "19.1197,72.8468",
         "2025-09-22 17:40:00", "19.1197,72.8468", "Present", "Office", "", ""),
    ],
    enum_cols={7: ["Present", "Absent", "Half Day", "On Leave", "Week Off", "Holiday"],
               8: ["Field Visit", "Office", "Site Visit", "Remote"]},
    key_col=0,
)

# ---------------------------------------------------------------- Leave_Requests
add_sheet(
    "Leave_Requests",
    ["Leave_ID", "Employee_ID", "Leave_Type", "From_Date", "To_Date", "Reason",
     "Status", "Approved_By"],
    [
        ("LV-0001", "EMP004", "Casual", "2025-10-02", "2025-10-03", "Family function",
         "Pending", ""),
    ],
    enum_cols={2: ["Casual", "Sick", "Earned", "Unpaid"],
               6: ["Pending", "Approved", "Rejected"]},
    key_col=0,
)

# ---------------------------------------------------------------- Expenses
add_sheet(
    "Expenses",
    ["Expense_ID", "Employee_ID", "Date", "Category", "Related_Lead_or_Project", "Amount",
     "Payment_Mode", "Receipt_Photo", "Description", "Status", "Approved_By",
     "Approval_Date", "Rejection_Reason"],
    [
        ("EXP-0001", "EMP003", "2025-09-22", "Travel/Fuel", "LEAD-250901-0001", 450,
         "Cash", "", "Bike fuel for site visit", "Submitted", "", "", ""),
        ("EXP-0002", "EMP005", "2025-09-20", "Site Visit", "PRJ-0001", 1200,
         "Company Card", "", "Toll + labour transport", "Approved", "EMP001",
         "2025-09-21", ""),
    ],
    enum_cols={3: ["Travel/Fuel", "Vehicle Maintenance", "Food & Accommodation",
                   "Client Entertainment", "Site Visit", "Communication/Mobile",
                   "Office Supplies", "Other"],
               6: ["Cash", "Company Card", "UPI", "Reimbursement"],
               9: ["Draft", "Submitted", "Approved", "Rejected", "Reimbursed"]},
    key_col=0,
)

# ---------------------------------------------------------------- Users (security)
add_sheet(
    "Users",
    ["User_Email", "Employee_ID", "App_Role", "Active"],
    [
        ("rohit.sharma@saleshigh.in", "EMP001", "Admin", "Yes"),
        ("anita.verma@saleshigh.in", "EMP002", "Manager", "Yes"),
        ("vikram.singh@saleshigh.in", "EMP003", "Executive", "Yes"),
        ("priya.nair@saleshigh.in", "EMP004", "Executive", "Yes"),
        ("suresh.patil@saleshigh.in", "EMP005", "Executive", "Yes"),
    ],
    enum_cols={2: ["Admin", "Manager", "Executive"], 3: ["Yes", "No"]},
    key_col=0,
)

wb.save("SalesHigh_Solar_CRM.xlsx")
print("Workbook written: SalesHigh_Solar_CRM.xlsx")
print("Tabs:", wb.sheetnames)
