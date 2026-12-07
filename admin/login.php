/* ==============================
   CAMPUSCONNECT - NAVY & WHITE
================================ */

* {
    box-sizing: border-box;
}

:root {
    --navy: #102A43;
    --navy-light: #163B5C;
    --blue: #2563EB;
    --white: #FFFFFF;
    --background: #F3F6FA;
    --light-blue: #EAF1FF;
    --text: #172B4D;
    --muted: #64748B;
    --border: #D9E2EC;
    --danger: #C62828;
}

body {
    margin: 0;
    font-family: Arial, sans-serif;
    background: var(--background);
    color: var(--text);
    line-height: 1.6;
}

/* Navigation */

header {
    background: var(--navy);
    color: white;
    min-height: 68px;
    padding: 14px 5%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 18px;
    box-shadow: 0 3px 14px #102a4320;
}

.brand {
    font-size: 23px;
    font-weight: bold;
    color: white;
    text-decoration: none;
}

nav {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-wrap: wrap;
}

nav a {
    color: white;
    padding: 9px 13px;
    border-radius: 7px;
    text-decoration: none;
    font-size: 14px;
}

nav a:hover {
    background: #FFFFFF20;
    color: white;
}

/* Main Layout */

.container {
    max-width: 1120px;
    margin: 38px auto;
    padding: 0 22px;
}

h1, h2, h3 {
    color: var(--navy);
    line-height: 1.3;
}

h1 {
    font-size: 30px;
    margin-bottom: 22px;
}

h2 {
    font-size: 22px;
}

/* Login Page */

.login-page {
    min-height: 100vh;
    display: grid;
    place-items: center;
    padding: 28px;
    background: linear-gradient(
        135deg,
        #102A43 0%,
        #163B5C 48%,
        #EAF1F8 48%,
        #F3F6FA 100%
    );
}

.login-box {
    width: 100%;
    max-width: 430px;
    background: white;
    padding: 38px;
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 12px 34px #102a4312;
}

.login-box h1 {
    text-align: center;
    font-size: 32px;
    margin-bottom: 8px;
}

.login-box > p:first-of-type {
    text-align: center;
    color: var(--muted);
    margin-bottom: 28px;
}

.login-footer {
    text-align: center;
    color: var(--muted);
    margin-top: 20px;
}

/* Forms */

.form-box {
    max-width: 650px;
    margin: 44px auto;
    padding: 34px;
    background: white;
    border: 1px solid var(--border);
    border-radius: 14px;
    box-shadow: 0 12px 34px #102a4312;
}

label {
    display: block;
    font-weight: bold;
    font-size: 14px;
    margin: 10px 0 5px;
}

input, select, textarea {
    width: 100%;
    padding: 12px 13px;
    border: 1px solid #C7D2DF;
    border-radius: 8px;
    margin: 5px 0 14px;
    font: inherit;
    background: white;
    color: var(--text);
    outline: none;
}

input:focus,
select:focus,
textarea:focus {
    border-color: var(--blue);
    box-shadow: 0 0 0 3px #2563EB1A;
}

textarea {
    min-height: 110px;
}

/* Buttons */

.button,
button {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    gap: 7px;
    background: var(--navy);
    color: white;
    border: 1px solid var(--navy);
    border-radius: 8px;
    padding: 11px 17px;
    cursor: pointer;
    font-size: 14px;
    font-weight: bold;
    text-decoration: none;
    transition: 0.2s;
}

.button:hover,
button:hover {
    background: var(--navy-light);
    color: white;
    transform: translateY(-1px);
}

.button.full {
    display: flex;
    width: 100%;
    margin-top: 12px;
}

.button.secondary {
    background: var(--light-blue);
    color: var(--navy);
    border-color: #D4E2FF;
}

.button.outline {
    background: white;
    color: var(--navy);
    border-color: var(--border);
}

.button.danger,
button.danger {
    background: var(--danger);
    border-color: var(--danger);
    color: white;
}

.button.small,
button.small {
    padding: 7px 12px;
    font-size: 13px;
}

/* Dashboard Cards */

.grid {
    display: grid;
    grid-template-columns: repeat(
        auto-fit,
        minmax(250px, 1fr)
    );
    gap: 20px;
}

.card {
    background: white;
    padding: 24px;
    border: 1px solid var(--border);
    border-radius: 13px;
    box-shadow: 0 5px 18px #102a4309;
}

.card h2 {
    font-size: 30px;
    color: var(--navy);
}

.stats .card {
    border-top: 4px solid var(--blue);
}

/* Tables */

.table-wrap {
    overflow-x: auto;
    border: 1px solid var(--border);
    border-radius: 11px;
    background: white;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
}

th, td {
    text-align: left;
    padding: 14px 13px;
    border-bottom: 1px solid #E7EDF3;
    vertical-align: middle;
}

th {
    background: #EAF0F7;
    color: var(--navy);
    font-size: 13px;
}

td {
    font-size: 14px;
}

tr:last-child td {
    border-bottom: none;
}

tr:hover td {
    background: #FAFCFE;
}

/* Edit and Delete Actions */

.actions {
    display: flex;
    gap: 8px;
    align-items: center;
    flex-wrap: wrap;
}

.actions a {
    padding: 7px 12px;
    border: 1px solid #D4E2FF;
    border-radius: 7px;
    background: var(--light-blue);
    color: var(--navy);
    font-size: 13px;
    font-weight: bold;
}

.actions a:hover {
    background: #DCE8FF;
}

.inline {
    display: inline;
}

/* Back and Cancel Buttons */

.page-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    flex-wrap: wrap;
    margin-bottom: 22px;
}

.back-link {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    padding: 9px 14px;
    border: 1px solid var(--border);
    border-radius: 8px;
    background: white;
    color: var(--navy);
    font-weight: bold;
}

.back-link:hover {
    background: var(--light-blue);
    color: var(--navy);
}

.form-actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    margin-top: 8px;
}

/* Messages */

.error {
    background: #FDECEC;
    color: #9B1C1C;
    padding: 12px;
    border-radius: 8px;
}

.success {
    background: #E8F7EF;
    color: #17633D;
    padding: 12px;
    border-radius: 8px;
}

.muted {
    color: var(--muted);
}

/* Responsive Design */

@media (max-width: 650px) {

    header {
        flex-direction: column;
        align-items: flex-start;
        padding: 15px 20px;
    }

    .container {
        margin: 25px auto;
        padding: 0 15px;
    }

    .login-box {
        padding: 27px 22px;
    }

    .form-box {
        margin: 24px 14px;
        padding: 24px 19px;
    }

    h1 {
        font-size: 26px;
    }

    th, td {
        padding: 10px;
        font-size: 12px;
    }
}