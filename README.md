# FBR Digital Invoicing

A WordPress plugin for seamless integration with the FBR (Federal Board of Revenue) Digital Invoicing System. This plugin allows users to create, validate, and submit invoices directly to the FBR's API from their WordPress dashboard.

---

### Features

- **Invoice Creation:** A dedicated page to create new invoices with all the required fields.
- **Invoice Submission & Validation:** Handles secure API calls to submit and validate invoices with the FBR system.
- **Admin Dashboard:** A clean dashboard to monitor the status of your invoicing activities and access helpful resources.
- **Configurable Settings:** An easy-to-use settings page to configure the necessary API credentials, including the security token and API endpoints.

---

### Installation

1.  **Download:** Download the plugin files as a `.zip` archive.
2.  **Upload:** In your WordPress dashboard, go to **Plugins** > **Add New** > **Upload Plugin**. Select the downloaded `.zip` file and click "Install Now."
3.  **Activate:** Once the installation is complete, click "Activate Plugin."

---

### Configuration

After activating the plugin, you must configure your API settings.

1.  Navigate to the **FBR Invoicing** > **Settings** page in your WordPress admin menu.
2.  Enter your `Security Token`, `Post API URL`, and `Validate API URL` as provided by the FBR Digital Invoicing System.
3.  Enter your seller information, including the NTN, STN, and address.
4.  Save the changes.

---

### Usage

1.  To create a new invoice, go to **FBR Invoicing** > **Create Invoice**.
2.  Fill out the required fields for the invoice details and line items.
3.  Click the "Submit Invoice" button. The plugin will handle the API submission and display a success or error message.