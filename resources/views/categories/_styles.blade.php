<style>
.category-admin {
    --ca-ink: #172d47;
    --ca-ink-soft: #344c66;
    --ca-muted: #7e8fa3;
    --ca-line: #e4ecf3;
    --ca-teal: #14998d;
    --ca-blue: #216ca8;
    padding-bottom: 42px;
    color: var(--ca-ink);
}

.category-admin * {
    box-sizing: border-box;
}

.category-admin .ca-back {
    display: inline-flex;
    align-items: center;
    gap: 9px;
    margin: 0 0 18px 2px;
    color: #5d738b;
    font-size: .87rem;
    font-weight: 700;
    text-decoration: none;
    transition: color .18s ease, transform .18s ease;
}

.category-admin .ca-back:hover {
    color: var(--ca-teal);
    transform: translateX(-2px);
}

.category-admin .ca-back span:first-child {
    font-size: 1.12rem;
}

.category-admin .ca-hero,
.category-admin .ca-form-hero {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 25px;
    overflow: hidden;
    border: 1px solid #dce9f1;
    background:
        radial-gradient(circle at 87% 5%, #bfeee32b 0, transparent 32%),
        linear-gradient(118deg, #fff 0%, #f5fafc 65%, #eef9f6 100%);
    box-shadow: 0 17px 42px #183a570a;
}

.category-admin .ca-hero {
    min-height: 248px;
    padding: clamp(26px, 4.6vw, 44px);
    border-radius: 25px;
}

.category-admin .ca-hero:after {
    position: absolute;
    right: -92px;
    bottom: -178px;
    width: 350px;
    height: 350px;
    border: 1px solid #159d8c12;
    border-radius: 50%;
    content: "";
    pointer-events: none;
}

.category-admin .ca-hero-copy,
.category-admin .ca-form-hero-copy {
    position: relative;
    z-index: 1;
    max-width: 650px;
}

.category-admin .ca-eyebrow {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 11px;
    color: #138e82;
    font-size: .7rem;
    font-weight: 850;
    letter-spacing: .13em;
    text-transform: uppercase;
}

.category-admin .ca-eyebrow-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #21b29d;
    box-shadow: 0 0 0 4px #21b29d19;
}

.category-admin .ca-hero h1,
.category-admin .ca-form-hero h1 {
    margin: 0;
    color: var(--ca-ink);
    font-size: clamp(1.8rem, 4vw, 2.55rem);
    font-weight: 820;
    letter-spacing: -.055em;
    line-height: 1.08;
}

.category-admin .ca-hero-description {
    max-width: 580px;
    margin: 13px 0 0;
    color: #71839a;
    font-size: .94rem;
    line-height: 1.7;
}

.category-admin .ca-hero-note {
    display: flex;
    align-items: center;
    gap: 9px;
    margin-top: 20px;
    color: #58736e;
    font-size: .78rem;
    font-weight: 650;
}

.category-admin .ca-note-check {
    display: grid;
    width: 22px;
    height: 22px;
    place-items: center;
    border-radius: 50%;
    background: #e0f5ef;
    color: #168778;
    font-size: .75rem;
    font-weight: 900;
}

.category-admin .ca-hero-art {
    position: relative;
    z-index: 1;
    flex: 0 0 210px;
    width: 210px;
    height: 175px;
    display: grid;
    place-items: center;
}

.category-admin .ca-art-ring {
    position: absolute;
    width: 172px;
    height: 76px;
    border: 1px solid #43b8a43b;
    border-radius: 50%;
    transform: rotate(-24deg);
}

.category-admin .ca-art-ring-two {
    transform: rotate(62deg);
}

.category-admin .ca-art-ring-one {
    transform: rotate(24deg);
}

.category-admin .ca-art-folder {
    position: relative;
    width: 91px;
    height: 74px;
    border: 1px solid #b7e6dd;
    border-radius: 15px;
    background: linear-gradient(145deg, #fff, #e7f8f3);
    box-shadow: 0 15px 32px #208f761d;
    transform: rotate(-7deg);
}

.category-admin .ca-folder-tab {
    position: absolute;
    top: -9px;
    left: 12px;
    width: 36px;
    height: 15px;
    border: 1px solid #b7e6dd;
    border-bottom: 0;
    border-radius: 8px 8px 0 0;
    background: #effaf7;
}

.category-admin .ca-folder-lines {
    position: absolute;
    top: 21px;
    left: 19px;
    display: grid;
    gap: 7px;
}

.category-admin .ca-folder-lines i {
    display: block;
    width: 38px;
    height: 3px;
    border-radius: 4px;
    background: #a9dcd2;
}

.category-admin .ca-folder-lines i:nth-child(2) {
    width: 29px;
}

.category-admin .ca-folder-lines i:nth-child(3) {
    width: 34px;
}

.category-admin .ca-folder-spark {
    position: absolute;
    right: -12px;
    bottom: -9px;
    display: grid;
    width: 32px;
    height: 32px;
    place-items: center;
    border: 3px solid white;
    border-radius: 50%;
    background: #20ae95;
    box-shadow: 0 6px 14px #168e7b30;
    color: white;
    font-size: .8rem;
}

.category-admin .ca-art-dot {
    position: absolute;
    display: block;
    border-radius: 50%;
    background: #77d4c2;
}

.category-admin .ca-art-dot-one {
    top: 24px;
    right: 29px;
    width: 10px;
    height: 10px;
}

.category-admin .ca-art-dot-two {
    bottom: 24px;
    left: 22px;
    width: 7px;
    height: 7px;
    background: #7bb8dc;
}

.category-admin .ca-stats {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 14px;
    margin-top: 18px;
}

.category-admin .ca-stat-card {
    position: relative;
    display: flex;
    min-height: 100px;
    align-items: center;
    gap: 13px;
    overflow: hidden;
    padding: 17px 19px;
    border: 1px solid var(--ca-line);
    border-radius: 16px;
    background: white;
    box-shadow: 0 9px 24px #183a5708;
}

.category-admin .ca-stat-icon {
    display: grid;
    flex: 0 0 43px;
    width: 43px;
    height: 43px;
    place-items: center;
    border: 1px solid transparent;
    border-radius: 14px;
    font-size: 1.05rem;
    font-weight: 850;
}

.category-admin .ca-stat-icon-all {
    border-color: #dceaf5;
    background: #f0f7fc;
    color: #347cae;
}

.category-admin .ca-stat-icon-active {
    border-color: #d5eee4;
    background: #effaf5;
    color: #18876b;
}

.category-admin .ca-stat-icon-inactive {
    border-color: #e4e8ed;
    background: #f5f7f9;
    color: #76879a;
}

.category-admin .ca-stat-copy {
    display: grid;
    gap: 4px;
}

.category-admin .ca-stat-label {
    color: #8594a6;
    font-size: .72rem;
    font-weight: 700;
}

.category-admin .ca-stat-copy strong {
    color: #233d58;
    font-size: 1.35rem;
    font-weight: 800;
    letter-spacing: -.04em;
    line-height: 1;
}

.category-admin .ca-stat-accent {
    position: absolute;
    right: -16px;
    bottom: -28px;
    width: 78px;
    height: 78px;
    border: 1px solid transparent;
    border-radius: 50%;
}

.category-admin .ca-accent-all {
    border-color: #d8eaf4;
    background: #edf6fb;
}

.category-admin .ca-accent-active {
    border-color: #d5eee4;
    background: #f0faf6;
}

.category-admin .ca-accent-inactive {
    border-color: #e8ecef;
    background: #f7f8f9;
}

.category-admin .ca-list-card {
    overflow: hidden;
    margin-top: 18px;
    border: 1px solid var(--ca-line);
    border-radius: 20px;
    background: white;
    box-shadow: 0 13px 32px #183a5709;
}

.category-admin .ca-list-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 18px;
    padding: 21px 23px;
    border-bottom: 1px solid #edf1f5;
}

.category-admin .ca-list-heading {
    display: flex;
    align-items: center;
    gap: 12px;
}

.category-admin .ca-list-icon {
    display: grid;
    flex: 0 0 42px;
    width: 42px;
    height: 42px;
    place-items: center;
    border: 1px solid #d9eee8;
    border-radius: 14px;
    background: #f0faf7;
    color: #168f83;
    font-size: 1rem;
    font-weight: 800;
}

.category-admin .ca-section-kicker {
    margin: 0 0 5px;
    color: #15958a;
    font-size: .64rem;
    font-weight: 850;
    letter-spacing: .12em;
    text-transform: uppercase;
}

.category-admin .ca-list-heading h2,
.category-admin .ca-form-card-heading h2 {
    margin: 0;
    color: #1c3652;
    font-size: 1.08rem;
    letter-spacing: -.025em;
}

.category-admin .ca-list-subtitle {
    margin: 6px 0 0;
    color: #8492a4;
    font-size: .78rem;
}

.category-admin .ca-button {
    display: inline-flex;
    min-height: 41px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 9px 13px;
    border: 1px solid transparent;
    border-radius: 10px;
    font: inherit;
    font-size: .8rem;
    font-weight: 750;
    text-align: center;
    text-decoration: none;
    white-space: nowrap;
    cursor: pointer;
    transition: transform .16s ease, box-shadow .16s ease, background .16s ease, border-color .16s ease;
}

.category-admin .ca-button:hover {
    transform: translateY(-1px);
}

.category-admin .ca-button:focus-visible {
    outline: 3px solid #35b8a955;
    outline-offset: 3px;
}

.category-admin .ca-button-primary {
    background: linear-gradient(130deg, #1879b5, #155f9c);
    box-shadow: 0 6px 14px #1767a824;
    color: white;
}

.category-admin .ca-button-primary:hover {
    box-shadow: 0 9px 19px #1767a833;
}

.category-admin .ca-button-plus {
    font-size: 1.05rem;
    font-weight: 500;
}

.category-admin .ca-table-wrap {
    overflow-x: auto;
}

.category-admin table.ca-table {
    width: 100%;
    min-width: 850px;
    border-collapse: collapse;
    font-size: .83rem;
}

.category-admin .ca-table th {
    padding: 12px 16px;
    border-bottom: 1px solid #e9eff4;
    background: #f8fafc;
    color: #8593a4;
    font-size: .64rem;
    font-weight: 850;
    letter-spacing: .09em;
    text-align: left;
    text-transform: uppercase;
}

.category-admin .ca-table td {
    padding: 14px 16px;
    border-bottom: 1px solid #eff3f7;
    color: #4d6177;
    vertical-align: middle;
}

.category-admin .ca-table tbody tr:last-child td {
    border-bottom: 0;
}

.category-admin .ca-table tbody tr {
    transition: background .15s ease;
}

.category-admin .ca-table tbody tr:hover {
    background: #fbfdfd;
}

.category-admin .ca-category-cell {
    display: flex;
    min-width: 180px;
    align-items: center;
    gap: 10px;
}

.category-admin .ca-category-symbol {
    display: grid;
    flex: 0 0 33px;
    width: 33px;
    height: 33px;
    place-items: center;
    border: 1px solid #dbeee8;
    border-radius: 11px;
    background: #f1faf7;
    color: #219482;
    font-size: .82rem;
}

.category-admin .ca-category-name {
    color: #283f59;
    font-size: .84rem;
    font-weight: 750;
}

.category-admin .ca-slug {
    display: inline-block;
    padding: 5px 8px;
    border: 1px solid #e3eaf0;
    border-radius: 7px;
    background: #f8fafc;
    color: #61758b;
    font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
    font-size: .72rem;
    overflow-wrap: anywhere;
}

.category-admin .ca-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 9px;
    border: 1px solid #dfe8ef;
    border-radius: 999px;
    background: #f6f9fb;
    color: #687d92;
    font-size: .7rem;
    font-weight: 750;
    white-space: nowrap;
}

.category-admin .ca-status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
}

.category-admin .ca-status-active {
    border-color: #cceade;
    background: #effaf5;
    color: #18836a;
}

.category-admin .ca-status-inactive {
    border-color: #e1e6eb;
    background: #f5f7f9;
    color: #7b8998;
}

.category-admin .ca-description-cell {
    max-width: 300px;
    color: #718198 !important;
    font-size: .78rem;
    line-height: 1.5;
}

.category-admin .ca-row-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 7px;
}

.category-admin .ca-row-actions form {
    display: inline-flex;
    margin: 0;
}

.category-admin .ca-button-edit,
.category-admin .ca-button-delete {
    min-height: 34px;
    padding: 7px 9px;
    border-color: #dfe8ef;
    background: white;
    color: #42617d;
    font-size: .72rem;
}

.category-admin .ca-button-edit:hover {
    border-color: #bee4d9;
    background: #f1faf6;
    color: #188376;
}

.category-admin .ca-button-delete {
    border-color: #f0dedc;
    color: #a85d56;
}

.category-admin .ca-button-delete:hover {
    border-color: #e9c3bf;
    background: #fff6f5;
    color: #a9433b;
}

.category-admin .ca-list-footer {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 13px 19px;
    border-top: 1px solid #edf1f5;
    background: #fbfcfd;
    color: #8997a8;
    font-size: .72rem;
}

.category-admin .ca-footer-check {
    margin-right: 5px;
    color: #168e81;
    font-weight: 900;
}

.category-admin .ca-footer-count {
    color: #60778e;
    font-weight: 750;
    white-space: nowrap;
}

.category-admin .ca-empty-state {
    display: grid;
    justify-items: center;
    padding: 43px 22px 40px;
    text-align: center;
}

.category-admin .ca-empty-illustration {
    position: relative;
    width: 68px;
    height: 62px;
    margin-bottom: 14px;
    border: 1px solid #d9eee7;
    border-radius: 20px;
    background: #f1faf7;
}

.category-admin .ca-empty-folder {
    position: absolute;
    left: 15px;
    bottom: 14px;
    width: 39px;
    height: 25px;
    border: 2px solid #79c4b4;
    border-radius: 6px;
    background: #fff;
}

.category-admin .ca-empty-folder:before {
    position: absolute;
    top: -7px;
    left: 2px;
    width: 16px;
    height: 7px;
    border: 2px solid #79c4b4;
    border-bottom: 0;
    border-radius: 5px 5px 0 0;
    background: #fff;
    content: "";
}

.category-admin .ca-empty-plus {
    position: absolute;
    top: 8px;
    right: 8px;
    display: grid;
    width: 24px;
    height: 24px;
    place-items: center;
    border: 2px solid white;
    border-radius: 50%;
    background: #20a98f;
    color: white;
    font-size: .9rem;
}

.category-admin .ca-empty-state h3 {
    margin: 0;
    color: #2a415b;
    font-size: .98rem;
}

.category-admin .ca-empty-state p {
    max-width: 440px;
    margin: 7px 0 16px;
    color: #8795a6;
    font-size: .81rem;
    line-height: 1.55;
}

.category-admin .ca-sr-only {
    position: absolute;
    width: 1px;
    height: 1px;
    overflow: hidden;
    clip: rect(0, 0, 0, 0);
    white-space: nowrap;
    clip-path: inset(50%);
}

.category-admin .ca-form-hero {
    min-height: 178px;
    padding: 28px clamp(22px, 4vw, 38px);
    border-radius: 22px;
}

.category-admin .ca-form-hero h1 {
    font-size: clamp(1.7rem, 3.5vw, 2.3rem);
}

.category-admin .ca-form-hero-copy > p:last-child {
    max-width: 570px;
    margin: 11px 0 0;
    color: #78899e;
    font-size: .9rem;
    line-height: 1.6;
}

.category-admin .ca-form-hero-mark {
    position: relative;
    z-index: 1;
    display: grid;
    flex: 0 0 74px;
    width: 74px;
    height: 74px;
    place-items: center;
    border: 1px solid #c8eae1;
    border-radius: 23px;
    background: linear-gradient(145deg, #fff, #e8f8f3);
    box-shadow: 0 12px 25px #208f7616;
    color: #159584;
    font-size: 2rem;
}

.category-admin .ca-edit-summary {
    position: relative;
    z-index: 1;
    display: grid;
    justify-items: start;
    gap: 8px;
    min-width: 185px;
    padding: 14px 16px;
    border: 1px solid #dceee8;
    border-radius: 14px;
    background: #ffffffb8;
}

.category-admin .ca-summary-label {
    color: #8796a7;
    font-size: .64rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}

.category-admin .ca-edit-summary strong {
    max-width: 270px;
    color: #28435d;
    font-size: .9rem;
    overflow-wrap: anywhere;
}

.category-admin .ca-form-layout {
    display: grid;
    grid-template-columns: minmax(0, 1.55fr) minmax(245px, .8fr);
    align-items: start;
    gap: 18px;
    margin-top: 18px;
}

.category-admin .ca-form-card,
.category-admin .ca-aside-card {
    border: 1px solid var(--ca-line);
    border-radius: 18px;
    background: white;
    box-shadow: 0 12px 30px #183a5708;
}

.category-admin .ca-form-card {
    overflow: hidden;
}

.category-admin .ca-form-card-heading {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 18px 21px;
    border-bottom: 1px solid #edf1f5;
}

.category-admin .ca-form {
    padding: 22px;
}

.category-admin .ca-form-field {
    margin-bottom: 19px;
}

.category-admin .ca-form-field label {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 0 7px;
    color: #354d67;
    font-size: .81rem;
    font-weight: 750;
}

.category-admin .ca-required,
.category-admin .ca-optional {
    display: inline-flex;
    padding: 3px 7px;
    border-radius: 999px;
    font-size: .61rem;
    font-weight: 800;
}

.category-admin .ca-required {
    background: #fff2ef;
    color: #b6594f;
}

.category-admin .ca-optional {
    background: #f1f5f8;
    color: #8190a0;
}

.category-admin .ca-form input,
.category-admin .ca-form textarea,
.category-admin .ca-form select {
    width: 100%;
    margin: 0;
    border: 1px solid #dce5ee;
    border-radius: 11px;
    background: #fbfdff;
    color: #243c57;
    font: inherit;
    font-size: .87rem;
    transition: border-color .18s ease, box-shadow .18s ease, background .18s ease;
}

.category-admin .ca-form input,
.category-admin .ca-form select {
    min-height: 46px;
    padding: 10px 13px;
}

.category-admin .ca-form textarea {
    min-height: 122px;
    padding: 12px 13px;
    line-height: 1.55;
    resize: vertical;
}

.category-admin .ca-form input::placeholder,
.category-admin .ca-form textarea::placeholder {
    color: #a1adba;
}

.category-admin .ca-form input:focus,
.category-admin .ca-form textarea:focus,
.category-admin .ca-form select:focus {
    outline: none;
    border-color: #3bb7a7;
    background: white;
    box-shadow: 0 0 0 4px #27b7a31a;
}

.category-admin .ca-form .is-invalid {
    border-color: #d87870;
    background: #fffafa;
}

.category-admin .ca-field-help {
    display: block;
    margin-top: 6px;
    color: #8796a7;
    font-size: .7rem;
    line-height: 1.45;
}

.category-admin .ca-field-error {
    display: block;
    margin-top: 6px;
    color: #ad463f;
    font-size: .73rem;
    font-weight: 650;
}

.category-admin .ca-select-wrap {
    position: relative;
}

.category-admin .ca-select-wrap select {
    padding-right: 39px;
    appearance: none;
    cursor: pointer;
}

.category-admin .ca-select-chevron {
    position: absolute;
    top: 9px;
    right: 13px;
    color: #7a8b9e;
    font-size: 1.15rem;
    pointer-events: none;
}

.category-admin .ca-slug-note,
.category-admin .ca-slug-current {
    display: flex;
    align-items: center;
    gap: 11px;
    margin: 2px 0 19px;
    padding: 12px 13px;
    border: 1px solid #d8eee7;
    border-radius: 12px;
    background: #f3fbf8;
}

.category-admin .ca-slug-note-icon {
    display: grid;
    flex: 0 0 28px;
    width: 28px;
    height: 28px;
    place-items: center;
    border-radius: 9px;
    background: #e0f2ec;
    color: #188b7c;
    font-family: ui-monospace, Consolas, monospace;
    font-size: .9rem;
    font-weight: 850;
}

.category-admin .ca-slug-note p {
    margin: 0;
    color: #52736d;
    font-size: .76rem;
    line-height: 1.5;
}

.category-admin .ca-slug-note strong {
    color: #28776d;
}

.category-admin .ca-slug-current {
    flex-wrap: wrap;
}

.category-admin .ca-slug-current > div {
    display: grid;
    flex: 1;
    gap: 4px;
}

.category-admin .ca-slug-current code,
.category-admin .ca-slug-preview code {
    color: #4d6c69;
    font-family: ui-monospace, SFMono-Regular, Consolas, monospace;
    font-size: .79rem;
    overflow-wrap: anywhere;
}

.category-admin .ca-slug-current-help {
    color: #77938c;
    font-size: .68rem;
}

.category-admin .ca-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 22px;
    padding-top: 17px;
    border-top: 1px solid #edf1f5;
}

.category-admin .ca-button-cancel {
    border-color: #dce5ed;
    background: white;
    color: #61758b;
}

.category-admin .ca-button-cancel:hover {
    background: #f7f9fb;
}

.category-admin .ca-form-aside {
    display: grid;
    gap: 14px;
}

.category-admin .ca-aside-card {
    padding: 19px;
}

.category-admin .ca-aside-icon {
    display: grid;
    width: 38px;
    height: 38px;
    margin-bottom: 15px;
    place-items: center;
    border: 1px solid #dceee8;
    border-radius: 12px;
    background: #f1faf7;
    color: #198d80;
    font-size: 1rem;
}

.category-admin .ca-aside-card h2 {
    margin: 0;
    color: #29425c;
    font-size: .96rem;
    letter-spacing: -.02em;
    line-height: 1.35;
}

.category-admin .ca-aside-card > p:not(.ca-section-kicker) {
    margin: 8px 0 0;
    color: #7e8fa2;
    font-size: .77rem;
    line-height: 1.65;
}

.category-admin .ca-step-row {
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 10px 0;
    border-bottom: 1px solid #edf1f5;
    color: #61758b;
    font-size: .76rem;
}

.category-admin .ca-step-row:last-child {
    padding-bottom: 0;
    border-bottom: 0;
}

.category-admin .ca-step-number {
    display: grid;
    flex: 0 0 25px;
    width: 25px;
    height: 25px;
    place-items: center;
    border-radius: 8px;
    background: #edf7f4;
    color: #168579;
    font-size: .68rem;
    font-weight: 850;
}

.category-admin .ca-slug-preview {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    margin-top: 15px;
    padding: 10px 11px;
    border: 1px solid #e0eee9;
    border-radius: 10px;
    background: #f6fbf9;
}

.category-admin .ca-slug-preview span {
    color: #8a9c9a;
    font-size: .67rem;
    font-weight: 750;
    text-transform: uppercase;
}

.category-admin .ca-aside-warning {
    border-color: #f0e4c9;
    background: linear-gradient(145deg, #fff, #fffdf7);
}

.category-admin .ca-warning-icon {
    display: grid;
    width: 30px;
    height: 30px;
    margin-bottom: 11px;
    place-items: center;
    border-radius: 10px;
    background: #fff7df;
    color: #a87b1f;
    font-weight: 900;
}

.category-admin .ca-aside-warning h2 {
    font-size: .87rem;
}

.category-admin .ca-aside-warning > p:not(.ca-section-kicker) {
    font-size: .73rem;
}

@media (max-width: 900px) {
    .category-admin .ca-form-layout {
        grid-template-columns: minmax(0, 1.3fr) minmax(220px, .8fr);
        gap: 13px;
    }

    .category-admin .ca-hero-art {
        flex-basis: 170px;
        width: 170px;
    }

    .category-admin .ca-stat-card {
        padding: 15px;
    }
}

@media (max-width: 720px) {
    .category-admin .ca-list-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .category-admin .ca-list-header > .ca-button {
        width: 100%;
    }

    .category-admin .ca-list-footer {
        align-items: flex-start;
        flex-direction: column;
    }
    .category-admin .ca-stats {
        gap: 9px;
    }

    .category-admin .ca-stat-card {
        min-height: 88px;
        gap: 9px;
        padding: 12px;
    }

    .category-admin .ca-stat-icon {
        flex-basis: 36px;
        width: 36px;
        height: 36px;
        border-radius: 12px;
    }

    .category-admin .ca-stat-label {
        font-size: .66rem;
    }

    .category-admin .ca-form-layout {
        grid-template-columns: 1fr;
    }

    .category-admin .ca-form-aside {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 560px) {
    .category-admin {
        padding-bottom: 28px;
    }

    .category-admin .ca-hero {
        min-height: 0;
        padding: 23px 20px;
        border-radius: 20px;
    }

    .category-admin .ca-hero-art {
        position: absolute;
        top: 10px;
        right: -38px;
        opacity: .28;
        transform: scale(.85);
    }

    .category-admin .ca-hero-description {
        max-width: 390px;
        font-size: .87rem;
    }

    .category-admin .ca-hero-note {
        align-items: flex-start;
        font-size: .72rem;
        line-height: 1.5;
    }

    .category-admin .ca-stats {
        grid-template-columns: 1fr;
    }

    .category-admin .ca-stat-card {
        min-height: 73px;
        padding: 12px 15px;
    }

    .category-admin .ca-list-header {
        align-items: flex-start;
        flex-direction: column;
        padding: 17px;
    }

    .category-admin .ca-list-header > .ca-button {
        width: 100%;
    }

    .category-admin .ca-table-wrap {
        overflow: visible;
    }

    .category-admin table.ca-table {
        min-width: 0;
    }

    .category-admin .ca-table thead {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    .category-admin .ca-table,
    .category-admin .ca-table tbody,
    .category-admin .ca-table tr,
    .category-admin .ca-table td {
        display: block;
        width: 100%;
    }

    .category-admin .ca-table tbody tr {
        padding: 11px 15px;
        border-bottom: 1px solid #edf1f5;
    }

    .category-admin .ca-table tbody tr:last-child {
        border-bottom: 0;
    }

    .category-admin .ca-table td {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border: 0;
        text-align: right;
    }

    .category-admin .ca-table td:before {
        flex: 0 0 auto;
        color: #98a5b2;
        content: attr(data-label);
        font-size: .64rem;
        font-weight: 800;
        letter-spacing: .04em;
        text-align: left;
        text-transform: uppercase;
    }

    .category-admin .ca-table td:first-child {
        display: block;
        padding-top: 4px;
    }

    .category-admin .ca-table td:first-child:before {
        display: none;
    }

    .category-admin .ca-category-cell {
        min-width: 0;
    }

    .category-admin .ca-description-cell {
        max-width: none;
        text-align: right;
    }

    .category-admin .ca-row-actions {
        justify-content: flex-end;
    }

    .category-admin .ca-list-footer {
        align-items: flex-start;
        flex-direction: column;
    }

    .category-admin .ca-form-hero {
        min-height: 0;
        padding: 22px 20px;
        border-radius: 19px;
    }

    .category-admin .ca-form-hero-mark {
        flex-basis: 52px;
        width: 52px;
        height: 52px;
        border-radius: 16px;
        font-size: 1.5rem;
    }

    .category-admin .ca-edit-summary {
        min-width: 0;
        padding: 10px 12px;
    }

    .category-admin .ca-form-card-heading {
        padding: 16px;
    }

    .category-admin .ca-form {
        padding: 17px;
    }

    .category-admin .ca-form-aside {
        grid-template-columns: 1fr;
    }

    .category-admin .ca-form-actions {
        flex-direction: column-reverse;
    }

    .category-admin .ca-form-actions .ca-button {
        width: 100%;
    }
}

@media (prefers-reduced-motion: reduce) {
    .category-admin *,
    .category-admin *:before,
    .category-admin *:after {
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }
}
/* LearnBridge login visual system */
.category-admin .ca-hero,
.category-admin .ca-form-hero {
    border-color: #ffffff22;
    background: radial-gradient(ellipse at 78% 4%, #2dd4bf18 0, transparent 34%), linear-gradient(145deg, #143b63 0%, #102b4a 48%, #10243e 100%);
    box-shadow: 0 24px 60px #050b1833;
}
.category-admin .ca-hero:after {
    border-color: #ffffff12;
}
.category-admin .ca-eyebrow {
    color: #b4f3e8;
}
.category-admin .ca-hero h1,
.category-admin .ca-form-hero h1 {
    color: #fff;
}
.category-admin .ca-hero-description,
.category-admin .ca-form-hero-copy > p:last-child {
    color: #c2d1e1;
}
.category-admin .ca-hero-note {
    color: #b4f3e8;
}
.category-admin .ca-button-primary {
    background: linear-gradient(100deg, #137f89, #1cac9d);
    box-shadow: 0 10px 22px #109b9140;
}
.category-admin .ca-button-primary:hover {
    box-shadow: 0 14px 27px #109b914d;
}
.category-admin .ca-form input:focus,
.category-admin .ca-form textarea:focus,
.category-admin .ca-form select:focus {
    border-color: #35bcae;
    box-shadow: 0 0 0 4px #36c6b31c;
}
</style>
