<style>
.verification-admin {
    --va-ink: #162b45;
    --va-ink-soft: #30465f;
    --va-muted: #78899e;
    --va-line: #e5edf4;
    --va-teal: #119b8c;
    --va-blue: #236da8;
    color: var(--va-ink);
    padding-bottom: 42px;
}

.verification-admin * {
    box-sizing: border-box;
}

.verification-admin .va-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 18px 2px;
    color: #5f748d;
    font-size: .87rem;
    font-weight: 700;
    text-decoration: none;
    transition: color .18s ease, transform .18s ease;
}

.verification-admin .va-back:hover {
    color: var(--va-teal);
    transform: translateX(-2px);
}

.verification-admin .va-back span:first-child {
    font-size: 1.12rem;
}

.verification-admin .va-hero {
    position: relative;
    display: flex;
    min-height: 260px;
    align-items: center;
    justify-content: space-between;
    gap: 30px;
    overflow: hidden;
    padding: clamp(27px, 5vw, 48px);
    border: 1px solid #dce9f1;
    border-radius: 26px;
    background:
        radial-gradient(circle at 78% 4%, #c5f0e52e 0, transparent 33%),
        linear-gradient(118deg, #fff 0%, #f5fafc 62%, #eef9f7 100%);
    box-shadow: 0 18px 46px #183a570b;
}

.verification-admin .va-hero:after {
    position: absolute;
    right: -70px;
    bottom: -150px;
    width: 330px;
    height: 330px;
    border: 1px solid #29a99912;
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.verification-admin .va-hero-content {
    position: relative;
    z-index: 1;
    max-width: 650px;
}

.verification-admin .va-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 12px;
    color: #168d82;
    font-size: .71rem;
    font-weight: 850;
    letter-spacing: .13em;
    text-transform: uppercase;
}

.verification-admin .va-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #20b19d;
    box-shadow: 0 0 0 4px #20b19d18;
}

.verification-admin .va-hero h1,
.verification-admin .va-detail-hero h1 {
    margin: 0;
    color: var(--va-ink);
    font-size: clamp(1.85rem, 4vw, 2.65rem);
    font-weight: 800;
    letter-spacing: -.055em;
    line-height: 1.08;
}

.verification-admin .va-hero-description {
    max-width: 570px;
    margin: 13px 0 0;
    color: #71839a;
    font-size: .96rem;
    line-height: 1.7;
}

.verification-admin .va-hero-meta {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
    color: #59716f;
    font-size: .78rem;
    font-weight: 650;
}

.verification-admin .va-meta-icon {
    display: grid;
    width: 22px;
    height: 22px;
    place-items: center;
    border-radius: 50%;
    background: #e1f5ef;
    color: #138577;
    font-size: .74rem;
    font-weight: 900;
}

.verification-admin .va-hero-art {
    position: relative;
    flex: 0 0 220px;
    width: 220px;
    height: 180px;
    display: grid;
    place-items: center;
}

.verification-admin .va-orbit {
    position: absolute;
    border: 1px solid #58bcb039;
    border-radius: 50%;
    transform: rotate(-22deg);
}

.verification-admin .va-orbit-one {
    width: 182px;
    height: 82px;
}

.verification-admin .va-orbit-two {
    width: 182px;
    height: 82px;
    transform: rotate(62deg);
}

.verification-admin .va-hero-icon {
    position: relative;
    display: grid;
    width: 92px;
    height: 92px;
    place-items: center;
    border: 1px solid #bfe9df;
    border-radius: 28px;
    background: linear-gradient(145deg, #fff, #e8f8f4);
    box-shadow: 0 16px 32px #1b92741c;
    color: #188f85;
    transform: rotate(-5deg);
}

.verification-admin .va-building-icon {
    font-size: 2.7rem;
    line-height: 1;
}

.verification-admin .va-check-icon {
    position: absolute;
    right: -11px;
    bottom: -7px;
    display: grid;
    width: 34px;
    height: 34px;
    place-items: center;
    border: 3px solid white;
    border-radius: 50%;
    background: #1bad91;
    box-shadow: 0 5px 12px #137e6929;
    color: white;
    font-size: .88rem;
    font-weight: 900;
}

.verification-admin .va-floating-dot {
    position: absolute;
    display: block;
    border-radius: 50%;
    background: #83d8c7;
}

.verification-admin .va-floating-dot-one {
    top: 29px;
    right: 35px;
    width: 11px;
    height: 11px;
}

.verification-admin .va-floating-dot-two {
    bottom: 26px;
    left: 27px;
    width: 7px;
    height: 7px;
    background: #7bb6db;
}

.verification-admin .va-filter-card {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    margin-top: 20px;
    padding: 20px 22px;
    border: 1px solid var(--va-line);
    border-radius: 19px;
    background: white;
    box-shadow: 0 10px 28px #183a5708;
}

.verification-admin .va-filter-intro {
    display: flex;
    align-items: center;
    gap: 13px;
}

.verification-admin .va-filter-icon {
    display: grid;
    flex: 0 0 43px;
    width: 43px;
    height: 43px;
    place-items: center;
    border: 1px solid #d8eee9;
    border-radius: 14px;
    background: #f0faf7;
    color: #168f84;
    font-size: 1.45rem;
}

.verification-admin .va-filter-intro h2 {
    margin: 0;
    color: #1e3550;
    font-size: .95rem;
    letter-spacing: -.02em;
}

.verification-admin .va-filter-intro p {
    margin: 5px 0 0;
    color: #8392a5;
    font-size: .79rem;
    line-height: 1.45;
}

.verification-admin .va-filter-form {
    display: flex;
    min-width: min(100%, 450px);
    align-items: end;
    gap: 10px;
}

.verification-admin .va-field {
    flex: 1;
    min-width: 170px;
}

.verification-admin .va-field label,
.verification-admin .va-decision-card label {
    display: block;
    margin: 0 0 7px;
    color: #3d526c;
    font-size: .79rem;
    font-weight: 750;
}

.verification-admin .va-select-wrap {
    position: relative;
}

.verification-admin .va-select-wrap select {
    min-height: 44px;
    margin: 0;
    padding: 10px 38px 10px 12px;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    appearance: none;
    background: #fbfdff;
    color: #263e58;
    font: inherit;
    font-size: .84rem;
    cursor: pointer;
    transition: border-color .18s ease, box-shadow .18s ease;
}

.verification-admin .va-select-chevron {
    position: absolute;
    top: 8px;
    right: 13px;
    color: #75879b;
    font-size: 1.2rem;
    pointer-events: none;
}

.verification-admin .va-select-wrap select:focus,
.verification-admin textarea:focus {
    outline: none;
    border-color: #42b8a9;
    box-shadow: 0 0 0 4px #27b7a31a;
}

.verification-admin .va-button {
    display: inline-flex;
    min-height: 43px;
    align-items: center;
    justify-content: center;
    gap: 9px;
    padding: 10px 15px;
    border: 1px solid transparent;
    border-radius: 11px;
    font: inherit;
    font-size: .82rem;
    font-weight: 750;
    text-align: center;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease;
}

.verification-admin .va-button:hover {
    transform: translateY(-1px);
}

.verification-admin .va-button:focus-visible {
    outline: 3px solid #42b8a955;
    outline-offset: 3px;
}

.verification-admin .va-button-primary {
    background: linear-gradient(130deg, #1879b5, #155f9c);
    box-shadow: 0 6px 14px #1767a824;
    color: white;
}

.verification-admin .va-button-primary:hover {
    box-shadow: 0 9px 19px #1767a832;
}

.verification-admin .va-list-card {
    overflow: hidden;
    margin-top: 20px;
    border: 1px solid var(--va-line);
    border-radius: 20px;
    background: white;
    box-shadow: 0 14px 34px #183a5709;
}

.verification-admin .va-list-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 23px 24px 20px;
    border-bottom: 1px solid #edf1f5;
}

.verification-admin .va-section-kicker {
    margin: 0 0 6px;
    color: #14958a;
    font-size: .66rem;
    font-weight: 850;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.verification-admin .va-list-header h2,
.verification-admin .va-panel-heading h2 {
    margin: 0;
    color: #1b3552;
    font-size: 1.1rem;
    letter-spacing: -.025em;
}

.verification-admin .va-list-subtitle {
    margin: 7px 0 0;
    color: #8291a4;
    font-size: .81rem;
}

.verification-admin .va-count {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 7px 11px;
    border: 1px solid #dcefe9;
    border-radius: 999px;
    background: #f1faf7;
    color: #178477;
    font-size: .75rem;
    font-weight: 700;
    white-space: nowrap;
}

.verification-admin .va-count strong {
    font-size: .83rem;
}

.verification-admin .va-table-wrap {
    overflow-x: auto;
}

.verification-admin table.va-table {
    width: 100%;
    min-width: 770px;
    border-collapse: collapse;
    font-size: .84rem;
}

.verification-admin .va-table th {
    padding: 12px 18px;
    border-bottom: 1px solid #e9eff4;
    background: #f8fafc;
    color: #8492a4;
    font-size: .65rem;
    font-weight: 850;
    letter-spacing: .1em;
    text-align: left;
    text-transform: uppercase;
}

.verification-admin .va-table td {
    padding: 15px 18px;
    border-bottom: 1px solid #eff3f7;
    color: #4d6077;
    vertical-align: middle;
}

.verification-admin .va-table tbody tr:last-child td {
    border-bottom: 0;
}

.verification-admin .va-table tbody tr {
    transition: background .16s ease;
}

.verification-admin .va-table tbody tr:hover {
    background: #fbfdfd;
}

.verification-admin .va-institution-cell {
    display: flex;
    min-width: 205px;
    align-items: center;
    gap: 11px;
}

.verification-admin .va-avatar {
    display: grid;
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
    place-items: center;
    border: 1px solid #d6ebe7;
    border-radius: 13px;
    background: linear-gradient(145deg, #effaf7, #eaf3fa);
    color: #247f84;
    font-size: .9rem;
    font-weight: 850;
}

.verification-admin .va-institution-info {
    display: grid;
    gap: 4px;
}

.verification-admin .va-institution-info strong {
    color: #243b57;
    font-size: .86rem;
    font-weight: 750;
}

.verification-admin .va-institution-info small {
    color: #95a1b0;
    font-size: .72rem;
}

.verification-admin .va-type-chip {
    display: inline-flex;
    max-width: 190px;
    overflow: hidden;
    padding: 6px 9px;
    border: 1px solid #e1eaf1;
    border-radius: 8px;
    background: #f7fafc;
    color: #526981;
    font-size: .75rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.verification-admin .va-website-text {
    display: block;
    max-width: 220px;
    overflow: hidden;
    color: #58738d;
    font-size: .79rem;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.verification-admin .va-dash {
    color: #a0aab7;
    font-size: .78rem;
}

.verification-admin .va-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border: 1px solid #dce7ef;
    border-radius: 999px;
    background: #f5f8fb;
    color: #60758b;
    font-size: .71rem;
    font-weight: 750;
    white-space: nowrap;
}

.verification-admin .va-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.verification-admin .va-status-pending {
    border-color: #f0e0b8;
    background: #fff9ea;
    color: #a27818;
}

.verification-admin .va-status-approved {
    border-color: #ccece0;
    background: #effaf5;
    color: #198366;
}

.verification-admin .va-status-rejected {
    border-color: #f2d8d5;
    background: #fff5f4;
    color: #b34d45;
}

.verification-admin .va-action-cell {
    text-align: right;
}

.verification-admin .va-button-light {
    min-height: 36px;
    padding: 8px 11px;
    border-color: #dce7f0;
    background: white;
    color: #315c7c;
    font-size: .75rem;
}

.verification-admin .va-button-light:hover {
    border-color: #bfe5db;
    background: #f4fbf8;
    color: #167f77;
}

.verification-admin .va-list-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 20px;
    border-top: 1px solid #edf1f5;
    background: #fbfcfd;
    color: #8b99aa;
    font-size: .74rem;
}

.verification-admin .va-footer-check {
    margin-right: 5px;
    color: #169887;
    font-weight: 900;
}

.verification-admin .va-footer-total {
    color: #637991;
    font-weight: 700;
}

.verification-admin .va-empty-state {
    display: grid;
    justify-items: center;
    padding: 48px 20px 44px;
    text-align: center;
}

.verification-admin .va-empty-art {
    position: relative;
    width: 65px;
    height: 65px;
    margin-bottom: 15px;
    border: 1px solid #dceee9;
    border-radius: 21px;
    background: #f0faf7;
}

.verification-admin .va-empty-paper {
    position: absolute;
    top: 14px;
    left: 20px;
    width: 26px;
    height: 34px;
    border: 2px solid #8bcabd;
    border-radius: 5px;
    background: #fff;
}

.verification-admin .va-empty-paper:after {
    position: absolute;
    top: 9px;
    left: 5px;
    width: 12px;
    height: 2px;
    background: #b6ded6;
    box-shadow: 0 6px #b6ded6, 0 12px #b6ded6;
    content: "";
}

.verification-admin .va-empty-check {
    position: absolute;
    right: 9px;
    bottom: 9px;
    display: grid;
    width: 23px;
    height: 23px;
    place-items: center;
    border: 2px solid white;
    border-radius: 50%;
    background: #22a88f;
    color: white;
    font-size: .7rem;
    font-weight: 900;
}

.verification-admin .va-empty-state h3 {
    margin: 0;
    color: #2a405b;
    font-size: .98rem;
}

.verification-admin .va-empty-state p {
    margin: 7px 0 0;
    color: #8a99aa;
    font-size: .83rem;
}

.verification-admin .va-detail-hero {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 22px;
    margin-bottom: 20px;
    padding: 25px 27px;
    border: 1px solid #dce9f1;
    border-radius: 23px;
    background:
        radial-gradient(circle at 90% 0%, #c7f0e52a 0, transparent 30%),
        linear-gradient(120deg, #fff, #f4fafb);
    box-shadow: 0 14px 36px #183a5709;
}

.verification-admin .va-detail-heading {
    display: flex;
    min-width: 0;
    align-items: center;
    gap: 17px;
}

.verification-admin .va-avatar-large {
    flex-basis: 64px;
    width: 64px;
    height: 64px;
    border-radius: 20px;
    font-size: 1.35rem;
}

.verification-admin .va-detail-title-wrap {
    min-width: 0;
}

.verification-admin .va-detail-title-wrap .va-eyebrow {
    margin-bottom: 8px;
}

.verification-admin .va-detail-hero h1 {
    overflow-wrap: anywhere;
    font-size: clamp(1.55rem, 3.2vw, 2.2rem);
}

.verification-admin .va-detail-meta {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    margin-top: 9px;
    color: #7e8ea1;
    font-size: .8rem;
}

.verification-admin .va-meta-divider {
    color: #b0bdc9;
}

.verification-admin .va-current-status {
    display: grid;
    justify-items: end;
    gap: 8px;
}

.verification-admin .va-status-label {
    color: #8594a6;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .04em;
    text-transform: uppercase;
}

.verification-admin .va-alert {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    margin: 0 0 16px;
    padding: 13px 15px;
    border: 1px solid transparent;
    border-radius: 13px;
    font-size: .86rem;
    line-height: 1.5;
}

.verification-admin .va-alert-success {
    border-color: #c5eadf;
    background: #effaf6;
    color: #176f61;
}

.verification-admin .va-alert-error {
    border-color: #f0d2cf;
    background: #fff5f4;
    color: #a7433c;
}

.verification-admin .va-alert-symbol {
    display: grid;
    flex: 0 0 22px;
    width: 22px;
    height: 22px;
    place-items: center;
    border-radius: 50%;
    background: #ffffff9c;
    font-weight: 900;
}

.verification-admin .va-alert ul {
    margin: 5px 0 0;
    padding-left: 18px;
}

.verification-admin .va-detail-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(300px, .85fr);
    align-items: start;
    gap: 18px;
}

.verification-admin .va-detail-main {
    display: grid;
    gap: 18px;
    min-width: 0;
}

.verification-admin .va-panel {
    overflow: hidden;
    border: 1px solid var(--va-line);
    border-radius: 19px;
    background: white;
    box-shadow: 0 12px 30px #183a5708;
}

.verification-admin .va-panel-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 19px 21px;
    border-bottom: 1px solid #edf1f5;
}

.verification-admin .va-panel-icon {
    display: grid;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 14px;
    font-size: 1.1rem;
    font-weight: 800;
}

.verification-admin .va-icon-blue {
    background: #edf5fc;
    color: #367cac;
}

.verification-admin .va-icon-teal {
    background: #edfaf6;
    color: #198d7d;
}

.verification-admin .va-info-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 11px;
    margin: 0;
    padding: 20px 21px;
}

.verification-admin .va-info-item {
    min-width: 0;
    padding: 13px 14px;
    border: 1px solid #e8eef4;
    border-radius: 12px;
    background: #fbfdff;
}

.verification-admin .va-info-wide {
    grid-column: 1 / -1;
}

.verification-admin .va-info-item dt {
    margin: 0 0 6px;
    color: #8493a5;
    font-size: .66rem;
    font-weight: 850;
    letter-spacing: .09em;
    text-transform: uppercase;
}

.verification-admin .va-info-item dd {
    margin: 0;
    color: #2e455f;
    font-size: .86rem;
    font-weight: 600;
    line-height: 1.55;
    overflow-wrap: anywhere;
}

.verification-admin .va-inline-link {
    color: #1873a7;
    text-decoration: none;
    overflow-wrap: anywhere;
}

.verification-admin .va-inline-link:hover {
    color: #108f86;
    text-decoration: underline;
}

.verification-admin .va-description {
    min-height: 25px;
    color: #53677d !important;
    font-weight: 450 !important;
    white-space: pre-line;
}

.verification-admin .va-review-tip {
    display: flex;
    align-items: flex-start;
    gap: 10px;
    margin: 0 21px 20px;
    padding: 12px 13px;
    border: 1px solid #d9eee8;
    border-radius: 11px;
    background: #f3fbf8;
}

.verification-admin .va-tip-icon {
    display: grid;
    flex: 0 0 20px;
    width: 20px;
    height: 20px;
    place-items: center;
    border-radius: 50%;
    background: #dcefe9;
    color: #168579;
    font-size: .76rem;
    font-weight: 900;
}

.verification-admin .va-review-tip p {
    margin: 0;
    color: #557770;
    font-size: .77rem;
    line-height: 1.55;
}

.verification-admin .va-history-heading {
    justify-content: flex-start;
}

.verification-admin .va-history-heading .va-count {
    margin-left: auto;
}

.verification-admin .va-history-empty {
    display: flex;
    align-items: center;
    gap: 13px;
    padding: 23px 21px;
}

.verification-admin .va-history-empty-icon {
    display: grid;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    place-items: center;
    border-radius: 14px;
    background: #f2f6f9;
    color: #8598a9;
    font-size: 1.2rem;
}

.verification-admin .va-history-empty strong {
    color: #344a63;
    font-size: .86rem;
}

.verification-admin .va-history-empty p {
    margin: 5px 0 0;
    color: #8795a6;
    font-size: .77rem;
}

.verification-admin .va-history-list {
    padding: 3px 21px 10px;
}

.verification-admin .va-history-item {
    position: relative;
    display: flex;
    gap: 13px;
    padding: 17px 0;
    border-bottom: 1px solid #edf1f5;
}

.verification-admin .va-history-item:last-child {
    border-bottom: 0;
}

.verification-admin .va-history-marker {
    position: relative;
    z-index: 1;
    display: grid;
    flex: 0 0 30px;
    width: 30px;
    height: 30px;
    place-items: center;
    border: 1px solid #dce9e4;
    border-radius: 50%;
    background: white;
    color: #438879;
    font-size: .76rem;
    font-weight: 900;
}

.verification-admin .va-history-marker-approved {
    border-color: #ccece0;
    background: #effaf5;
    color: #198366;
}

.verification-admin .va-history-marker-rejected {
    border-color: #f0d7d3;
    background: #fff5f4;
    color: #b34d45;
}

.verification-admin .va-history-content {
    flex: 1;
    min-width: 0;
}

.verification-admin .va-history-topline {
    display: flex;
    flex-wrap: wrap;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.verification-admin .va-history-time {
    color: #95a1b0;
    font-size: .72rem;
}

.verification-admin .va-history-admin {
    margin: 8px 0 0;
    color: #718198;
    font-size: .78rem;
}

.verification-admin .va-history-admin strong {
    color: #40566f;
}

.verification-admin .va-history-note {
    margin-top: 11px;
    padding: 10px 12px;
    border-left: 2px solid #dcebe7;
    border-radius: 0 9px 9px 0;
    background: #f8fbfa;
}

.verification-admin .va-note-label {
    color: #84978f;
    font-size: .64rem;
    font-weight: 850;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.verification-admin .va-history-note p {
    margin: 4px 0 0;
    color: #53677b;
    font-size: .8rem;
    line-height: 1.55;
    white-space: pre-line;
    overflow-wrap: anywhere;
}

.verification-admin .va-decision-column {
    display: grid;
    gap: 14px;
    min-width: 0;
}

.verification-admin .va-decision-card {
    padding: 20px;
    border: 1px solid var(--va-line);
    border-radius: 18px;
    background: white;
    box-shadow: 0 12px 30px #183a5708;
}

.verification-admin .va-approve-card {
    border-top: 3px solid #2aa68e;
}

.verification-admin .va-reject-card {
    border-top: 3px solid #dc8178;
}

.verification-admin .va-decision-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 13px;
}

.verification-admin .va-decision-icon {
    display: grid;
    width: 37px;
    height: 37px;
    place-items: center;
    border-radius: 12px;
    background: #edfaf5;
    color: #198b74;
    font-size: 1rem;
    font-weight: 900;
}

.verification-admin .va-reject-card .va-decision-icon {
    background: #fff2f0;
    color: #c15b51;
}

.verification-admin .va-decision-step {
    color: #9aa6b3;
    font-size: .62rem;
    font-weight: 850;
    letter-spacing: .1em;
}

.verification-admin .va-decision-card h2 {
    margin: 0;
    color: #203953;
    font-size: 1.03rem;
    letter-spacing: -.02em;
}

.verification-admin .va-decision-card > p {
    margin: 7px 0 17px;
    color: #8190a2;
    font-size: .79rem;
    line-height: 1.55;
}

.verification-admin .va-decision-card label {
    color: #4a5e73;
    font-size: .75rem;
}

.verification-admin .va-decision-card label span:not(.va-required) {
    color: #9aa6b3;
    font-weight: 500;
}

.verification-admin .va-required {
    margin-left: 5px;
    color: #b64f46;
    font-size: .68rem;
    font-weight: 800;
}

.verification-admin .va-decision-card textarea {
    min-height: 96px;
    margin: 0;
    padding: 11px 12px;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    background: #fbfdff;
    color: #263e58;
    font: inherit;
    font-size: .81rem;
    line-height: 1.5;
    resize: vertical;
    transition: border-color .18s ease, box-shadow .18s ease;
}

.verification-admin .va-decision-card textarea::placeholder {
    color: #a7b1bd;
}

.verification-admin .va-field-hint {
    margin: 6px 0 13px;
    color: #99a5b2;
    font-size: .67rem;
}

.verification-admin .va-button-approve,
.verification-admin .va-button-reject {
    width: 100%;
    min-height: 45px;
}

.verification-admin .va-button-approve {
    background: linear-gradient(110deg, #138c82, #21a78d);
    box-shadow: 0 7px 15px #15927d2a;
    color: white;
}

.verification-admin .va-button-approve:hover {
    box-shadow: 0 10px 20px #15927d39;
}

.verification-admin .va-button-reject {
    border-color: #efd7d4;
    background: #fff7f6;
    color: #ad4e46;
}

.verification-admin .va-button-reject:hover {
    border-color: #e4b8b2;
    background: #fff0ee;
}

.verification-admin .va-already-approved {
    display: flex;
    align-items: flex-start;
    gap: 9px;
    padding: 12px;
    border: 1px solid #cfece1;
    border-radius: 11px;
    background: #f0faf6;
    color: #287b67;
    font-size: .77rem;
    font-weight: 650;
    line-height: 1.5;
}

.verification-admin .va-already-approved span:first-child {
    flex: 0 0 auto;
    font-weight: 900;
}

.verification-admin .va-decision-footnote {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 0 4px;
    color: #8796a8;
    font-size: .72rem;
    line-height: 1.5;
}

.verification-admin .va-decision-footnote span {
    color: #168e82;
    font-size: .88rem;
}

.verification-admin .va-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    clip-path: inset(50%);
}

@media (max-width: 900px) {
    .verification-admin .va-hero-art {
        flex-basis: 175px;
        width: 175px;
    }

    .verification-admin .va-detail-layout {
        grid-template-columns: minmax(0, 1fr) minmax(270px, .82fr);
        gap: 14px;
    }

    .verification-admin .va-decision-card {
        padding: 17px;
    }
}

@media (max-width: 740px) {
    .verification-admin .va-hero {
        min-height: 0;
        padding: 27px;
    }

    .verification-admin .va-hero-art {
        flex-basis: 135px;
        width: 135px;
        transform: scale(.82);
    }

    .verification-admin .va-filter-card {
        align-items: stretch;
        flex-direction: column;
        gap: 17px;
    }

    .verification-admin .va-filter-form {
        min-width: 0;
    }

    .verification-admin .va-detail-layout {
        grid-template-columns: 1fr;
    }

    .verification-admin .va-decision-column {
        grid-template-columns: repeat(2, minmax(0, 1fr));
        align-items: start;
    }

    .verification-admin .va-decision-footnote {
        grid-column: 1 / -1;
    }
}

@media (max-width: 640px) {
    .verification-admin .va-decision-column {
        grid-template-columns: 1fr;
    }

    .verification-admin .va-decision-footnote {
        grid-column: auto;
    }
}
@media (max-width: 560px) {
    .verification-admin {
        padding-bottom: 28px;
    }

    .verification-admin .va-hero {
        align-items: flex-start;
        padding: 23px 21px;
        border-radius: 21px;
    }

    .verification-admin .va-hero-art {
        position: absolute;
        top: 6px;
        right: -35px;
        opacity: .32;
        transform: scale(.85);
    }

    .verification-admin .va-hero-description {
        max-width: 390px;
        font-size: .88rem;
    }

    .verification-admin .va-hero-meta {
        align-items: flex-start;
        font-size: .72rem;
        line-height: 1.5;
    }

    .verification-admin .va-filter-card {
        padding: 17px;
        border-radius: 16px;
    }

    .verification-admin .va-filter-form {
        align-items: stretch;
        flex-direction: column;
    }

    .verification-admin .va-field {
        min-width: 0;
    }

    .verification-admin .va-list-header {
        align-items: flex-start;
        padding: 19px 17px;
    }

    .verification-admin .va-list-subtitle {
        max-width: 270px;
        line-height: 1.5;
    }

    .verification-admin .va-count {
        padding: 6px 8px;
        font-size: .68rem;
    }

    .verification-admin .va-table-wrap {
        overflow: visible;
    }

    .verification-admin table.va-table {
        min-width: 0;
    }

    .verification-admin .va-table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    .verification-admin .va-table,
    .verification-admin .va-table tbody,
    .verification-admin .va-table tr,
    .verification-admin .va-table td {
        display: block;
        width: 100%;
    }

    .verification-admin .va-table tbody tr {
        padding: 10px 16px;
        border-bottom: 1px solid #edf1f5;
    }

    .verification-admin .va-table tbody tr:last-child {
        border-bottom: 0;
    }

    .verification-admin .va-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 8px 0;
        border-bottom: 0;
        text-align: right;
    }

    .verification-admin .va-table td:before {
        flex: 0 0 auto;
        color: #98a4b1;
        content: attr(data-label);
        font-size: .67rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-align: left;
        text-transform: uppercase;
    }

    .verification-admin .va-table td:first-child {
        display: block;
        padding-top: 5px;
    }

    .verification-admin .va-table td:first-child:before {
        display: none;
    }

    .verification-admin .va-institution-cell {
        min-width: 0;
    }

    .verification-admin .va-action-cell {
        justify-content: space-between;
    }

    .verification-admin .va-list-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .verification-admin .va-detail-hero {
        align-items: flex-start;
        flex-direction: column;
        padding: 19px;
        border-radius: 19px;
    }

    .verification-admin .va-detail-heading {
        align-items: flex-start;
        gap: 12px;
    }

    .verification-admin .va-avatar-large {
        flex-basis: 48px;
        width: 48px;
        height: 48px;
        border-radius: 15px;
        font-size: 1.05rem;
    }

    .verification-admin .va-current-status {
        display: flex;
        align-items: center;
        justify-items: initial;
        gap: 9px;
        padding-left: 60px;
    }

    .verification-admin .va-info-grid {
        grid-template-columns: 1fr;
        padding: 15px;
    }

    .verification-admin .va-info-wide {
        grid-column: auto;
    }

    .verification-admin .va-review-tip {
        margin: 0 15px 15px;
    }

    .verification-admin .va-panel-heading {
        padding: 16px 15px;
    }

    .verification-admin .va-history-list {
        padding-right: 15px;
        padding-left: 15px;
    }

    .verification-admin .va-decision-column {
        grid-template-columns: 1fr;
    }

    .verification-admin .va-decision-footnote {
        grid-column: auto;
    }
}

@media (prefers-reduced-motion: reduce) {
    .verification-admin *,
    .verification-admin *:before,
    .verification-admin *:after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }
}
/* LearnBridge login visual system */
.verification-admin .va-hero,
.verification-admin .va-detail-hero {
    position: relative;
    overflow: hidden;
    border-color: #ffffff22;
    background: radial-gradient(ellipse at 78% 4%, #2dd4bf18 0, transparent 34%), linear-gradient(145deg, #143b63 0%, #102b4a 48%, #10243e 100%);
    box-shadow: 0 24px 60px #050b1833;
}
.verification-admin .va-hero:after {
    border-color: #ffffff12;
}
.verification-admin .va-eyebrow {
    color: #b4f3e8;
}
.verification-admin .va-hero h1,
.verification-admin .va-detail-hero h1 {
    color: #fff;
}
.verification-admin .va-hero-description,
.verification-admin .va-detail-meta {
    color: #c2d1e1;
}
.verification-admin .va-hero-meta,
.verification-admin .va-status-label {
    color: #b4f3e8;
}
.verification-admin .va-meta-icon {
    background: linear-gradient(145deg, #56dfc4, #1faeaa);
    color: white;
}
.verification-admin .va-detail-hero .va-eyebrow {
    color: #b4f3e8;
}
.verification-admin .va-detail-hero .va-meta-divider {
    color: #8ea7bd;
}
.verification-admin .va-button-primary,
.verification-admin .va-button-approve {
    background: linear-gradient(100deg, #137f89, #1cac9d);
    box-shadow: 0 10px 22px #109b9140;
}
.verification-admin .va-button-primary:hover,
.verification-admin .va-button-approve:hover {
    box-shadow: 0 14px 27px #109b914d;
}
</style>
