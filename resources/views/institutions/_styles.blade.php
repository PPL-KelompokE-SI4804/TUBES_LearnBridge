<style>
.institution-admin {
    --ia-ink: #172b45;
    --ia-muted: #718198;
    --ia-line: #e5ecf4;
    --ia-blue: #1767a8;
    --ia-teal: #0c978e;
    color: var(--ia-ink);
}
.institution-admin .ia-back {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    margin-bottom: 20px;
    color: #46617d;
    text-decoration: none;
    font-size: .9rem;
    font-weight: 700;
}
.institution-admin .ia-hero {
    position: relative;
    overflow: hidden;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 24px;
    padding: clamp(24px, 4vw, 38px);
    border: 1px solid #dce9f2;
    border-radius: 24px;
    background: radial-gradient(circle at 88% 8%, #b6efe42e 0, transparent 30%), linear-gradient(120deg, #fff 0%, #f4fafc 100%);
    box-shadow: 0 16px 40px #1937550b;
}
.institution-admin .ia-kicker {
    margin: 0 0 9px;
    color: var(--ia-teal);
    font-size: .72rem;
    font-weight: 800;
    letter-spacing: .13em;
    text-transform: uppercase;
}
.institution-admin .ia-hero h1 {
    margin: 0;
    color: var(--ia-ink);
    font-size: clamp(1.8rem, 4vw, 2.6rem);
    letter-spacing: -.055em;
    line-height: 1.08;
}
.institution-admin .ia-hero-copy {
    max-width: 600px;
    margin: 12px 0 0;
    color: var(--ia-muted);
    line-height: 1.65;
}
.institution-admin .ia-hero-mark {
    flex: 0 0 72px;
    width: 72px;
    height: 72px;
    display: grid;
    place-items: center;
    border: 1px solid #c8eee6;
    border-radius: 23px;
    background: linear-gradient(145deg, #e6faf5, #f5fbff);
    color: #0c9188;
    font-size: 1.8rem;
    font-weight: 800;
}
.institution-admin .ia-toolbar {
    display: grid;
    grid-template-columns: minmax(220px, 1.5fr) minmax(180px, 1fr) auto;
    align-items: end;
    gap: 14px;
}
.institution-admin .ia-toolbar label,
.institution-admin .ia-form label {
    display: block;
    margin: 0 0 7px;
    color: #3d526c;
    font-size: .82rem;
    font-weight: 750;
}
.institution-admin .ia-toolbar input,
.institution-admin .ia-toolbar select,
.institution-admin .ia-form input,
.institution-admin .ia-form select,
.institution-admin .ia-form textarea {
    min-height: 46px;
    margin: 0;
    padding: 11px 13px;
    border: 1px solid #dce5ef;
    border-radius: 11px;
    background: #fbfdff;
    color: var(--ia-ink);
    transition: border-color .18s, box-shadow .18s;
}
.institution-admin .ia-toolbar input:focus,
.institution-admin .ia-toolbar select:focus,
.institution-admin .ia-form input:focus,
.institution-admin .ia-form select:focus,
.institution-admin .ia-form textarea:focus {
    outline: none;
    border-color: #47bcae;
    box-shadow: 0 0 0 4px #26b8a51c;
}
.institution-admin .ia-btn {
    display: inline-flex;
    min-height: 42px;
    align-items: center;
    justify-content: center;
    gap: 8px;
    padding: 10px 15px;
    border: 1px solid transparent;
    border-radius: 11px;
    background: linear-gradient(135deg, #1877b9, #145f9c);
    box-shadow: 0 5px 12px #1767a822;
    color: white;
    text-decoration: none;
    font-size: .86rem;
    font-weight: 750;
    cursor: pointer;
    transition: transform .16s, box-shadow .16s;
}
.institution-admin .ia-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 8px 18px #1767a833;
}
.institution-admin .ia-btn-light {
    border-color: #dce8f1;
    background: #fff;
    box-shadow: none;
    color: #315271;
}
.institution-admin .ia-btn-danger {
    border-color: #f2d7d5;
    background: #fff8f7;
    box-shadow: none;
    color: #ae4840;
}
.institution-admin .ia-card {
    margin-top: 18px;
    padding: 0;
    overflow: hidden;
    border: 1px solid var(--ia-line);
    border-radius: 19px;
    background: white;
    box-shadow: 0 12px 34px #19375509;
}
.institution-admin .ia-card-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    padding: 20px 22px;
    border-bottom: 1px solid #edf1f6;
}
.institution-admin .ia-card-head h2 {
    margin: 0;
    color: var(--ia-ink);
    font-size: 1.08rem;
    letter-spacing: -.02em;
}
.institution-admin .ia-count {
    padding: 6px 10px;
    border: 1px solid #dbeee9;
    border-radius: 999px;
    background: #f1fbf8;
    color: #138178;
    font-size: .76rem;
    font-weight: 750;
    white-space: nowrap;
}
.institution-admin .ia-table-wrap {
    overflow-x: auto;
}
.institution-admin table.ia-table {
    width: 100%;
    min-width: 760px;
    border-collapse: collapse;
    font-size: .88rem;
}
.institution-admin .ia-table th {
    padding: 13px 18px;
    border-bottom: 1px solid #e9eef4;
    background: #f8fafc;
    color: #75859a;
    font-size: .68rem;
    font-weight: 800;
    letter-spacing: .09em;
    text-transform: uppercase;
}
.institution-admin .ia-table td {
    padding: 15px 18px;
    border-bottom: 1px solid #eff3f7;
    color: #40536b;
    vertical-align: middle;
}
.institution-admin .ia-table tbody tr:last-child td {
    border-bottom: 0;
}
.institution-admin .ia-table tbody tr:hover {
    background: #fbfdfd;
}
.institution-admin .ia-name {
    display: block;
    color: #1c3552;
    font-weight: 750;
    text-decoration: none;
}
.institution-admin .ia-name:hover {
    color: var(--ia-blue);
}
.institution-admin .ia-sub {
    display: block;
    margin-top: 4px;
    color: #8998aa;
    font-size: .76rem;
}
.institution-admin .ia-badge {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    padding: 6px 10px;
    border: 1px solid #dce8f1;
    border-radius: 999px;
    background: #f4f8fc;
    color: #49637e;
    font-size: .72rem;
    font-weight: 750;
    white-space: nowrap;
}
.institution-admin .ia-badge:before {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: currentColor;
    content: "";
}
.institution-admin .ia-badge.is-pending {
    border-color: #f2e1b7;
    background: #fff9e9;
    color: #9a6a0b;
}
.institution-admin .ia-badge.is-approved,
.institution-admin .ia-badge.is-active {
    border-color: #cdece2;
    background: #effaf6;
    color: #168064;
}
.institution-admin .ia-badge.is-rejected,
.institution-admin .ia-badge.is-inactive {
    border-color: #f2d8d6;
    background: #fff5f4;
    color: #b54c45;
}
.institution-admin .ia-actions {
    display: flex;
    align-items: center;
    gap: 7px;
    white-space: nowrap;
}
.institution-admin .ia-actions form {
    margin: 0;
}
.institution-admin .ia-empty {
    padding: 42px 20px;
    text-align: center;
}
.institution-admin .ia-empty-icon {
    width: 54px;
    height: 54px;
    display: grid;
    place-items: center;
    margin: 0 auto 12px;
    border-radius: 18px;
    background: #eff8f7;
    color: #168f86;
    font-size: 1.3rem;
    font-weight: 800;
}
.institution-admin .ia-empty h3 {
    margin: 0 0 6px;
    color: #263d59;
}
.institution-admin .ia-empty p {
    margin: 0;
    color: var(--ia-muted);
    font-size: .9rem;
}
.institution-admin .ia-pagination {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 15px 20px;
    border-top: 1px solid #edf1f6;
    color: #7a899d;
    font-size: .82rem;
}
.institution-admin .ia-pagination a {
    color: #1767a8;
    font-weight: 700;
    text-decoration: none;
}
.institution-admin .ia-form-card {
    padding: clamp(20px, 4vw, 30px);
}
.institution-admin .ia-form-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 18px 20px;
}
.institution-admin .ia-field {
    min-width: 0;
}
.institution-admin .ia-field-full {
    grid-column: 1/-1;
}
.institution-admin .ia-help {
    display: block;
    margin-top: 7px;
    color: #8493a7;
    font-size: .77rem;
    line-height: 1.5;
}
.institution-admin .ia-section-title {
    grid-column: 1/-1;
    margin: 5px 0 -5px;
    padding-top: 7px;
    color: #1b3c5b;
    font-size: .91rem;
    font-weight: 800;
}
.institution-admin .ia-note {
    display: flex;
    gap: 10px;
    margin: 20px 0;
    padding: 13px 15px;
    border: 1px solid #d6eee8;
    border-radius: 12px;
    background: #f3fbf8;
    color: #3b6b63;
    font-size: .84rem;
    line-height: 1.5;
}
.institution-admin .ia-note:before {
    content: "i";
    flex: 0 0 21px;
    width: 21px;
    height: 21px;
    display: grid;
    place-items: center;
    border-radius: 50%;
    background: #d9f2eb;
    color: #138477;
    font-weight: 800;
}
.institution-admin .ia-form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 9px;
    margin-top: 23px;
    padding-top: 18px;
    border-top: 1px solid #edf1f6;
}
.institution-admin .ia-error-list {
    margin: 14px 0;
    padding: 13px 16px;
    border: 1px solid #f0d5d2;
    border-radius: 12px;
    background: #fff6f5;
    color: #a9433b;
}
.institution-admin .ia-detail-grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 12px;
}
.institution-admin .ia-detail {
    padding: 15px;
    border: 1px solid #e8eef4;
    border-radius: 13px;
    background: #fbfdff;
}
.institution-admin .ia-detail dt {
    margin-bottom: 6px;
    color: #8391a3;
    font-size: .7rem;
    font-weight: 800;
    letter-spacing: .08em;
    text-transform: uppercase;
}
.institution-admin .ia-detail dd {
    margin: 0;
    color: #2b425e;
    font-size: .91rem;
    line-height: 1.6;
    overflow-wrap: anywhere;
}
.institution-admin .ia-detail-wide {
    grid-column: 1/-1;
}
.institution-admin .ia-detail-grid {
    padding: 20px;
}
.institution-admin .ia-status-row {
    margin-top: 16px;
}
@media (max-width: 720px) {
    .institution-admin .ia-hero {
        align-items: flex-start;
    }
    .institution-admin .ia-hero-mark {
        flex-basis: 52px;
        width: 52px;
        height: 52px;
        border-radius: 17px;
        font-size: 1.35rem;
    }
    .institution-admin .ia-toolbar {
        grid-template-columns: 1fr;
    }
    .institution-admin .ia-toolbar .ia-btn {
        width: 100%;
    }
    .institution-admin .ia-pagination {
        align-items: flex-start;
        flex-direction: column;
    }
    .institution-admin .ia-form-grid,
    .institution-admin .ia-detail-grid {
        grid-template-columns: 1fr;
    }
    .institution-admin .ia-field-full,
    .institution-admin .ia-section-title,
    .institution-admin .ia-detail-wide {
        grid-column: auto;
    }
}
/* LearnBridge login visual system */
.institution-admin .ia-hero {
    border-color: #ffffff22;
    background: radial-gradient(ellipse at 78% 4%, #2dd4bf18 0, transparent 34%), linear-gradient(145deg, #143b63 0%, #102b4a 48%, #10243e 100%);
    box-shadow: 0 24px 60px #050b1833;
}
.institution-admin .ia-kicker {
    color: #b4f3e8;
}
.institution-admin .ia-hero h1 {
    color: #fff;
}
.institution-admin .ia-hero-copy {
    color: #c2d1e1;
}
.institution-admin .ia-hero-mark {
    border-color: #b3f1e34d;
    background: linear-gradient(145deg, #56dfc4, #1faeaa);
    box-shadow: 0 8px 24px #26c9b536;
    color: white;
}
.institution-admin .ia-btn:not(.ia-btn-light):not(.ia-btn-danger) {
    background: linear-gradient(100deg, #137f89, #1cac9d);
    box-shadow: 0 10px 22px #109b9140;
}
.institution-admin .ia-btn:not(.ia-btn-light):not(.ia-btn-danger):hover {
    box-shadow: 0 14px 27px #109b914d;
}
.institution-admin .ia-toolbar input:focus,
.institution-admin .ia-toolbar select:focus,
.institution-admin .ia-form input:focus,
.institution-admin .ia-form select:focus,
.institution-admin .ia-form textarea:focus {
    border-color: #35bcae;
    box-shadow: 0 0 0 4px #36c6b31c;
}
</style>
