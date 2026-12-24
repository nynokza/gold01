<!doctype html>
<html lang="th">
 <head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="วิเคราะห์ทองคำ XAUUSD และตลาดการเงิน วันที่ 24 ธันวาคม 2569">
  <title>วิเคราะห์ทองคำ XAUUSD | 24 ธันวาคม 2569</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Bai+Jamjuree:wght@400;500;600;700&family=Kanit:wght@400;500;600;700&family=Mitr:wght@400;500;600&family=Noto+Sans+Thai:wght@400;500;600;700&family=Prompt:wght@400;500;600;700&family=Sarabun:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="/_sdk/element_sdk.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
  <style>
    body {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Sarabun', 'Noto Sans Thai', sans-serif;
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      color: #ffffff;
      min-height: 100%;
      width: 100%;
      transition: all 0.3s ease;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 3% 4%;
      padding-top: 80px;
    }

    .header {
      text-align: center;
      margin-bottom: 3%;
      padding: 3% 2%;
      background: rgba(255, 215, 0, 0.1);
      border-radius: 20px;
      border: 2px solid rgba(255, 215, 0, 0.3);
    }

    .gold-icon {
      font-size: 4em;
      margin-bottom: 2%;
    }

    h1 {
      font-size: 2.2em;
      margin: 2% 0 1% 0;
      background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
      background-clip: text;
    }

    .navigation-buttons {
      display: flex;
      justify-content: center;
      gap: 15px;
      margin: 20px 0;
    }

    .nav-btn {
      background: rgba(255, 215, 0, 0.15);
      border: 2px solid #ffd700;
      color: #ffd700;
      padding: 10px 24px;
      border-radius: 10px;
      cursor: pointer;
      font-weight: bold;
      font-size: 0.95em;
      transition: all 0.3s ease;
      font-family: 'Sarabun', 'Noto Sans Thai', sans-serif;
    }

    .nav-btn:hover {
      background: rgba(255, 215, 0, 0.3);
      transform: scale(1.05);
      box-shadow: 0 4px 15px rgba(255, 215, 0, 0.3);
    }

    .nav-btn:active {
      transform: scale(0.98);
    }

    .date {
      color: #a0a0a0;
      font-size: 1.1em;
      margin-top: 15px;
    }

    .overview-section {
      background: rgba(255, 255, 255, 0.05);
      border-radius: 20px;
      padding: 3%;
      margin-bottom: 3%;
      border: 1px solid rgba(255, 215, 0, 0.2);
    }

    .section-title {
      font-size: 1.6em;
      margin-bottom: 2%;
      color: #ffd700;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .highlight-box {
      background: rgba(255, 215, 0, 0.1);
      border-left: 4px solid #ffd700;
      padding: 2.5%;
      margin: 2% 0;
      border-radius: 10px;
    }

    .stats-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2%;
      margin: 3% 0;
    }

    .stat-card {
      background: rgba(255, 255, 255, 0.08);
      padding: 3%;
      border-radius: 15px;
      border: 1px solid rgba(255, 215, 0, 0.2);
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .stat-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 20px rgba(255, 215, 0, 0.2);
    }

    .stat-icon {
      font-size: 2em;
      margin-bottom: 2%;
    }

    .stat-label {
      color: #a0a0a0;
      font-size: 0.95em;
      margin-bottom: 1%;
    }

    .stat-value {
      font-size: 1.4em;
      font-weight: bold;
      color: #ffd700;
    }

    .zones-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2%;
      margin: 3% 0;
    }

    .zone-card {
      background: rgba(255, 255, 255, 0.05);
      padding: 3%;
      border-radius: 15px;
      border: 2px solid;
    }

    .zone-card.support {
      border-color: #4ade80;
      background: rgba(74, 222, 128, 0.05);
    }

    .zone-card.resistance {
      border-color: #f87171;
      background: rgba(248, 113, 113, 0.05);
    }

    .zone-title {
      font-size: 1.3em;
      font-weight: bold;
      margin-bottom: 2%;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .zone-card.support .zone-title {
      color: #4ade80;
    }

    .zone-card.resistance .zone-title {
      color: #f87171;
    }

    .zone-level {
      background: rgba(255, 255, 255, 0.1);
      padding: 2%;
      border-radius: 10px;
      margin: 2% 0;
    }

    .zone-price {
      font-size: 1.3em;
      font-weight: bold;
      margin-bottom: 1%;
    }

    .zone-description {
      color: #d0d0d0;
      font-size: 0.95em;
      line-height: 1.6;
    }

    .strategy-box {
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.1) 0%, rgba(255, 215, 0, 0.05) 100%);
      border: 2px solid #ffd700;
      border-radius: 20px;
      padding: 3%;
      margin: 3% 0;
    }

    .strategy-main {
      font-size: 1.4em;
      font-weight: bold;
      color: #ffd700;
      margin-bottom: 2%;
      text-align: center;
    }

    .trade-plan {
      background: rgba(255, 255, 255, 0.08);
      padding: 2.5%;
      border-radius: 15px;
      margin: 2% 0;
    }

    .trade-detail {
      display: flex;
      justify-content: space-between;
      padding: 1.5% 0;
      border-bottom: 1px solid rgba(255, 255, 255, 0.1);
    }

    .trade-detail:last-child {
      border-bottom: none;
    }

    .trade-label {
      color: #a0a0a0;
      font-weight: 500;
    }

    .trade-value {
      color: #ffd700;
      font-weight: bold;
    }

    .summary-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
      gap: 2%;
      margin-top: 3%;
    }

    .summary-item {
      background: rgba(255, 255, 255, 0.05);
      padding: 3%;
      border-radius: 15px;
      border-left: 4px solid #ffd700;
    }

    .bullet-list {
      list-style: none;
      padding: 0;
      margin: 2% 0;
    }

    .bullet-list li {
      padding: 1.5% 0 1.5% 4%;
      position: relative;
      line-height: 1.8;
      color: #e0e0e0;
    }

    .bullet-list li:before {
      content: "✦";
      position: absolute;
      left: 0;
      color: #ffd700;
      font-weight: bold;
    }

    .control-panel {
      position: fixed;
      top: 20px;
      right: 20px;
      z-index: 1000;
      display: flex;
      gap: 10px;
      flex-wrap: wrap;
      justify-content: flex-end;
    }

    .control-btn {
      background: rgba(255, 215, 0, 0.2);
      border: 2px solid #ffd700;
      color: #ffd700;
      padding: 12px 20px;
      border-radius: 12px;
      cursor: pointer;
      font-weight: bold;
      font-size: 0.9em;
      transition: all 0.3s ease;
      backdrop-filter: blur(10px);
      display: flex;
      align-items: center;
      gap: 8px;
    }

    .control-btn:hover {
      background: rgba(255, 215, 0, 0.4);
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.3);
    }

    .control-btn:active {
      transform: translateY(0);
    }

    .dropdown {
      position: relative;
      display: inline-block;
    }

    .dropdown-content {
      display: none;
      position: absolute;
      right: 0;
      top: 100%;
      margin-top: 10px;
      background: rgba(26, 26, 46, 0.98);
      border: 2px solid #ffd700;
      border-radius: 12px;
      min-width: 200px;
      box-shadow: 0 8px 24px rgba(0, 0, 0, 0.5);
      backdrop-filter: blur(10px);
      overflow: hidden;
      z-index: 1001;
    }

    .dropdown-content.show {
      display: block;
      animation: fadeIn 0.3s ease;
    }

    @keyframes fadeIn {
      from {
        opacity: 0;
        transform: translateY(-10px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .dropdown-item {
      padding: 12px 20px;
      cursor: pointer;
      transition: all 0.2s ease;
      color: #ffffff;
      display: flex;
      align-items: center;
      gap: 10px;
      border-bottom: 1px solid rgba(255, 215, 0, 0.2);
    }

    .dropdown-item:last-child {
      border-bottom: none;
    }

    .dropdown-item:hover {
      background: rgba(255, 215, 0, 0.2);
      color: #ffd700;
    }

    .dropdown-item.active {
      background: rgba(255, 215, 0, 0.3);
      color: #ffd700;
      font-weight: bold;
    }

    .toast {
      position: fixed;
      bottom: 30px;
      right: 30px;
      background: rgba(255, 215, 0, 0.95);
      color: #1a1a2e;
      padding: 16px 24px;
      border-radius: 12px;
      font-weight: bold;
      box-shadow: 0 8px 24px rgba(255, 215, 0, 0.4);
      z-index: 2000;
      display: none;
      animation: slideIn 0.3s ease;
    }

    .toast.show {
      display: block;
    }

    @keyframes slideIn {
      from {
        opacity: 0;
        transform: translateX(100px);
      }
      to {
        opacity: 1;
        transform: translateX(0);
      }
    }

    @media print {
      .control-panel, .toast, .navigation-buttons {
        display: none !important;
      }
      
      body {
        background: white !important;
        color: black !important;
      }
      
      .container {
        padding-top: 20px !important;
      }
      
      .overview-section, .stat-card, .zone-card, .summary-item, .strategy-box {
        break-inside: avoid;
        page-break-inside: avoid;
      }
    }

    body.theme-dark {
      background: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
      color: #ffffff;
    }

    body.theme-light {
      background: linear-gradient(135deg, #f5f5f5 0%, #e0e0e0 100%);
      color: #1a1a2e;
    }

    body.theme-light .date,
    body.theme-light .stat-label,
    body.theme-light .zone-description,
    body.theme-light .trade-label {
      color: #666666;
    }

    body.theme-light .overview-section,
    body.theme-light .stat-card,
    body.theme-light .zone-card,
    body.theme-light .summary-item {
      background: rgba(255, 255, 255, 0.8);
      border-color: rgba(255, 215, 0, 0.5);
    }

    body.theme-blue {
      background: linear-gradient(135deg, #1e3a5f 0%, #2c5282 100%);
    }

    body.theme-green {
      background: linear-gradient(135deg, #1a3a2e 0%, #2d5f4c 100%);
    }

    body.theme-purple {
      background: linear-gradient(135deg, #2d1b4e 0%, #4a2c6f 100%);
    }

    @media (max-width: 1024px) {
      .container {
        padding: 3% 3%;
        padding-top: 80px;
      }

      h1 {
        font-size: 1.9em;
      }

      .section-title {
        font-size: 1.4em;
      }

      .stats-grid {
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
      }

      .control-panel {
        top: 10px;
        right: 10px;
        gap: 8px;
      }

      .control-btn {
        padding: 10px 16px;
        font-size: 0.85em;
      }

      .nav-btn {
        padding: 8px 18px;
        font-size: 0.9em;
      }
    }

    @media (max-width: 768px) {
      .container {
        padding: 4% 4%;
        padding-top: 140px;
      }

      .gold-icon {
        font-size: 3em;
      }

      h1 {
        font-size: 1.5em;
        margin: 3% 0 2% 0;
      }

      .navigation-buttons {
        flex-direction: column;
        gap: 10px;
        margin: 15px 0;
      }

      .nav-btn {
        width: 100%;
        padding: 10px 20px;
        font-size: 0.9em;
      }

      .date {
        font-size: 1em;
      }

      .section-title {
        font-size: 1.25em;
        flex-wrap: wrap;
      }

      .stats-grid,
      .zones-container,
      .summary-grid {
        grid-template-columns: 1fr;
        gap: 3%;
      }

      .stat-card {
        padding: 4%;
      }

      .stat-icon {
        font-size: 1.8em;
      }

      .stat-value {
        font-size: 1.3em;
      }

      .highlight-box {
        padding: 4%;
        font-size: 0.95em;
      }

      .zone-card {
        padding: 4%;
      }

      .zone-title {
        font-size: 1.2em;
      }

      .zone-price {
        font-size: 1.15em;
      }

      .strategy-main {
        font-size: 1.2em;
      }

      .trade-plan {
        padding: 4%;
      }

      .trade-detail {
        flex-direction: column;
        gap: 5px;
        padding: 3% 0;
      }

      .trade-value {
        font-size: 1.1em;
      }

      .bullet-list li {
        font-size: 0.95em;
        padding: 2% 0 2% 6%;
      }

      .summary-item {
        padding: 4%;
      }

      .control-panel {
        top: 10px;
        right: 10px;
        left: 10px;
        gap: 8px;
      }

      .control-btn {
        padding: 10px 14px;
        font-size: 0.8em;
        flex: 1;
        min-width: 120px;
        justify-content: center;
      }
    }

    @media (max-width: 480px) {
      .container {
        padding: 5% 4%;
        padding-top: 160px;
      }

      .gold-icon {
        font-size: 2.5em;
      }

      h1 {
        font-size: 1.3em;
      }

      .date {
        font-size: 0.9em;
      }

      .section-title {
        font-size: 1.15em;
      }

      .header {
        padding: 5% 3%;
      }

      .overview-section {
        padding: 5%;
      }

      .strategy-box {
        padding: 5%;
      }

      .stat-value {
        font-size: 1.2em;
      }

      .zone-price {
        font-size: 1.1em;
      }

      .strategy-main {
        font-size: 1.1em;
      }

      .control-btn {
        padding: 8px 12px;
        font-size: 0.75em;
        min-width: 100px;
      }

      .nav-btn {
        padding: 8px 16px;
        font-size: 0.85em;
      }
    }
  
    /* ---------- Weekly report components ---------- */
    *,
    *::before,
    *::after {
      box-sizing: border-box;
    }

    .section-sub {
      font-size: 0.62em;
      font-weight: 500;
      color: #a0a0a0;
      margin-left: 6px;
    }

    .sub-title {
      font-size: 1.25em;
      color: #ffd700;
      margin: 3% 0 1.5%;
      display: flex;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .text-muted {
      color: #b8b8b8;
      font-size: 0.92em;
      line-height: 1.7;
    }

    .highlight-box p {
      margin: 0;
      line-height: 1.8;
    }

    .highlight-box strong,
    .callout strong {
      color: #ffd700;
    }

    .news-grid,
    .day-grid {
      display: grid;
      gap: 2%;
      margin: 2% 0;
    }

    .news-grid {
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
    }

    .day-grid {
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    }

    .news-card,
    .day-card,
    .macro-card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 215, 0, 0.2);
      border-radius: 15px;
      padding: 3%;
      line-height: 1.7;
    }

    .news-card h3 {
      margin: 0 0 2%;
      font-size: 1.12em;
      color: #ffd700;
    }

    .news-card p,
    .day-card p {
      margin: 0 0 2%;
    }

    .news-impact {
      background: rgba(255, 215, 0, 0.08);
      border-left: 3px solid #ffd700;
      padding: 8px 12px;
      border-radius: 8px;
      font-size: 0.92em;
      color: #e0e0e0;
      margin-top: 2%;
      line-height: 1.7;
    }

    .news-impact strong {
      color: #ffd700;
    }

    .tag {
      display: inline-block;
      font-size: 0.78em;
      font-weight: 700;
      padding: 2px 10px;
      border-radius: 999px;
      border: 1px solid currentColor;
      white-space: nowrap;
    }

    .tag-bear {
      color: #f87171;
    }

    .tag-bull {
      color: #4ade80;
    }

    .tag-neutral {
      color: #facc15;
    }

    .macro-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
      gap: 2%;
      margin: 2% 0;
    }

    .macro-card .macro-label {
      color: #a0a0a0;
      font-size: 0.85em;
      margin-bottom: 4px;
    }

    .macro-card .macro-value {
      color: #ffd700;
      font-weight: 700;
      font-size: 1.2em;
      margin-bottom: 4px;
    }

    .macro-card .macro-note {
      font-size: 0.88em;
      color: #d0d0d0;
      line-height: 1.6;
    }

    /* ---------- Asset category pages ---------- */
    .page-view {
      animation: pageFadeIn 0.35s ease;
    }

    .page-view.is-hidden {
      display: none;
    }

    @keyframes pageFadeIn {
      from {
        opacity: 0;
        transform: translateY(8px);
      }
      to {
        opacity: 1;
        transform: translateY(0);
      }
    }

    .category-nav {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      align-items: center;
      gap: 8px;
      margin: 0 0 3%;
      padding: 14px 16px;
      background: rgba(255, 255, 255, 0.04);
      border: 1px solid rgba(255, 215, 0, 0.2);
      border-radius: 20px;
    }

    .category-link {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      gap: 5px;
      padding: 7px 13px;
      border-radius: 999px;
      border: 1px solid rgba(255, 215, 0, 0.4);
      background: rgba(255, 215, 0, 0.08);
      color: #ffe066;
      cursor: pointer;
      font-family: inherit;
      font-size: 0.86em;
      font-weight: 600;
      line-height: 1.4;
      transition: all 0.25s ease;
      white-space: nowrap;
    }

    .category-link:hover,
    .category-link.active {
      background: rgba(255, 215, 0, 0.3);
      color: #ffd700;
      transform: translateY(-2px);
      box-shadow: 0 4px 12px rgba(255, 215, 0, 0.25);
    }

    .asset-banner {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      gap: 14px;
      margin: 0 0 2.5%;
      padding: 2.2% 3%;
      border-radius: 20px;
      border: 2px solid rgba(255, 215, 0, 0.45);
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.16) 0%, rgba(255, 215, 0, 0.04) 100%);
    }

    .asset-group > .asset-banner {
      margin-top: 1%;
    }

    .asset-banner-main {
      flex: 1 1 320px;
      min-width: 0;
    }

    .asset-id {
      font-size: 0.78em;
      letter-spacing: 0.06em;
      text-transform: uppercase;
      color: #a0a0a0;
      font-weight: 700;
    }

    .asset-banner h2 {
      margin: 4px 0 6px;
      font-size: 1.6em;
      color: #ffd700;
      display: flex;
      align-items: center;
      flex-wrap: wrap;
      gap: 10px;
      line-height: 1.35;
    }

    .asset-desc {
      margin: 0;
      color: #d0d0d0;
      line-height: 1.7;
      font-size: 0.95em;
    }

    .asset-price-box {
      flex: 0 0 auto;
      text-align: right;
      padding: 10px 16px;
      border-radius: 14px;
      background: rgba(0, 0, 0, 0.22);
      border: 1px solid rgba(255, 215, 0, 0.25);
    }

    .asset-price-label {
      font-size: 0.78em;
      color: #a0a0a0;
      margin-bottom: 2px;
    }

    .asset-price-value {
      font-size: 1.25em;
      font-weight: 700;
      color: #ffffff;
      white-space: nowrap;
    }

    .asset-body-grid {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 2%;
      margin: 2% 0;
    }

    .asset-info-card {
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 215, 0, 0.2);
      border-radius: 15px;
      padding: 3%;
      line-height: 1.75;
    }

    .asset-info-card h4 {
      margin: 0 0 6px;
      color: #ffd700;
      font-size: 1em;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .asset-info-card p {
      margin: 0;
      color: #d8d8d8;
      font-size: 0.93em;
    }

    .asset-outlook-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
      gap: 2%;
      margin-top: 2%;
    }

    .asset-outlook-grid .callout {
      margin: 0;
      height: 100%;
    }

    .asset-section .zones-container {
      margin-bottom: 0;
    }

    .day-card .day-name {
      font-weight: 700;
      color: #ffd700;
      margin-bottom: 4px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      gap: 8px;
      flex-wrap: wrap;
    }

    .day-card .day-name > span:not(.tag) {
      font-size: 0.8em;
      font-weight: 500;
      color: #a0a0a0;
    }

    .day-card ul {
      margin: 4px 0 0;
      padding-left: 18px;
      font-size: 0.9em;
      line-height: 1.7;
    }

    .callout {
      background: rgba(255, 215, 0, 0.08);
      border: 1px solid rgba(255, 215, 0, 0.3);
      border-left: 4px solid #ffd700;
      border-radius: 12px;
      padding: 2.5%;
      margin: 2% 0;
      line-height: 1.8;
    }

    .pill-row {
      display: flex;
      flex-wrap: wrap;
      gap: 8px;
      margin: 1.5% 0;
    }

    .pill {
      background: rgba(255, 215, 0, 0.1);
      border: 1px solid rgba(255, 215, 0, 0.35);
      color: #ffe066;
      padding: 5px 12px;
      border-radius: 999px;
      font-size: 0.85em;
    }

    .stock-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 2%;
      margin-top: 2%;
    }

    .stock-card {
      display: flex;
      gap: 12px;
      background: rgba(255, 255, 255, 0.05);
      border: 1px solid rgba(255, 215, 0, 0.2);
      border-radius: 15px;
      padding: 3%;
      line-height: 1.65;
    }

    .stock-rank {
      width: 32px;
      height: 32px;
      flex: 0 0 32px;
      border-radius: 50%;
      background: rgba(255, 215, 0, 0.18);
      border: 1px solid rgba(255, 215, 0, 0.5);
      color: #ffd700;
      font-weight: 700;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 0.9em;
    }

    .stock-info h4 {
      margin: 0 0 4px;
      font-size: 1.02em;
      color: #ffffff;
    }

    .stock-info h4 span {
      color: #ffd700;
      font-weight: 700;
    }

    .stock-info p {
      margin: 0;
      font-size: 0.9em;
      color: #d0d0d0;
      line-height: 1.7;
    }

    .table-wrap {
      overflow-x: auto;
      margin: 2% 0;
      border-radius: 12px;
      border: 1px solid rgba(255, 215, 0, 0.2);
      -webkit-overflow-scrolling: touch;
    }

    .stock-table {
      width: 100%;
      border-collapse: collapse;
      min-width: 760px;
      font-size: 0.92em;
    }

    .stock-table th {
      background: rgba(255, 215, 0, 0.12);
      color: #ffd700;
      text-align: left;
      padding: 12px 14px;
      font-size: 0.95em;
      white-space: nowrap;
    }

    .stock-table td {
      padding: 12px 14px;
      border-top: 1px solid rgba(255, 255, 255, 0.08);
      vertical-align: top;
      line-height: 1.65;
    }

    .stock-table td:first-child {
      color: #ffd700;
      font-weight: 700;
      text-align: center;
      white-space: nowrap;
    }

    .stock-table .ticker {
      color: #ffd700;
      font-weight: 700;
      white-space: nowrap;
    }

    .stock-table .brokers {
      color: #b8b8b8;
      font-size: 0.92em;
      min-width: 150px;
    }

    .disclaimer {
      font-size: 0.85em;
      color: #a0a0a0;
      line-height: 1.8;
      text-align: center;
      padding: 2% 4% 4%;
      border-top: 1px dashed rgba(255, 215, 0, 0.25);
      margin-top: 3%;
    }

    .disclaimer p {
      margin: 0 0 6px;
    }

    .disclaimer strong {
      color: #d9d9d9;
    }

    /* ---------- Light theme refinements ---------- */
    body.theme-light .overview-section,
    body.theme-light .stat-card,
    body.theme-light .summary-item,
    body.theme-light .news-card,
    body.theme-light .asset-info-card,
    body.theme-light .day-card,
    body.theme-light .macro-card,
    body.theme-light .stock-card {
      background: rgba(255, 255, 255, 0.85);
      border-color: rgba(180, 140, 0, 0.35);
    }

    body.theme-light .zone-card.support {
      border-color: #16a34a;
      background: rgba(22, 163, 74, 0.08);
    }

    body.theme-light .zone-card.resistance {
      border-color: #dc2626;
      background: rgba(220, 38, 38, 0.08);
    }

    body.theme-light .bullet-list li,
    body.theme-light .zone-description,
    body.theme-light .asset-desc,
    body.theme-light .asset-info-card p,
    body.theme-light .macro-note,
    body.theme-light .stock-info p,
    body.theme-light .news-impact,
    body.theme-light .day-card ul,
    body.theme-light .trade-value,
    body.theme-light .text-muted,
    body.theme-light .news-card p,
    body.theme-light .day-card p {
      color: #333333;
    }

    body.theme-light h1 {
      background: linear-gradient(135deg, #7a5c00 0%, #b8860b 100%);
      -webkit-background-clip: text;
      background-clip: text;
    }

    body.theme-light .section-title,
    body.theme-light .sub-title,
    body.theme-light .stat-value,
    body.theme-light .zone-price,
    body.theme-light .strategy-main,
    body.theme-light .asset-banner h2,
    body.theme-light .asset-info-card h4,
    body.theme-light .macro-value,
    body.theme-light .stock-info h4 span,
    body.theme-light .stock-table .ticker,
    body.theme-light .stock-table td:first-child,
    body.theme-light .news-card h3,
    body.theme-light .highlight-box strong,
    body.theme-light .callout strong,
    body.theme-light .news-impact strong {
      color: #8a6a00;
    }

    body.theme-light .asset-price-value,
    body.theme-light .stock-info h4 {
      color: #1a1a2e;
    }

    body.theme-light .stock-table th {
      color: #8a6a00;
      background: rgba(180, 140, 0, 0.12);
    }

    body.theme-light .stock-table td {
      border-top-color: rgba(0, 0, 0, 0.08);
    }

    body.theme-light .stock-table .brokers,
    body.theme-light .day-card .day-name > span:not(.tag),
    body.theme-light .section-sub {
      color: #555555;
    }

    body.theme-light .category-nav {
      background: rgba(255, 255, 255, 0.7);
      border-color: rgba(180, 140, 0, 0.3);
    }

    body.theme-light .category-link {
      color: #7a5c00;
      border-color: rgba(180, 140, 0, 0.45);
      background: rgba(255, 215, 0, 0.14);
    }

    body.theme-light .category-link:hover,
    body.theme-light .category-link.active {
      background: rgba(255, 215, 0, 0.35);
      color: #5c4500;
    }

    body.theme-light .asset-banner {
      background: linear-gradient(135deg, rgba(255, 215, 0, 0.18) 0%, rgba(255, 255, 255, 0.65) 100%);
      border-color: rgba(180, 140, 0, 0.45);
    }

    body.theme-light .asset-id,
    body.theme-light .asset-price-label {
      color: #666666;
    }

    body.theme-light .asset-price-box {
      background: rgba(255, 255, 255, 0.8);
      border-color: rgba(180, 140, 0, 0.3);
    }

    body.theme-light .tag-bear {
      color: #b91c1c;
    }

    body.theme-light .tag-bull {
      color: #15803d;
    }

    body.theme-light .tag-neutral {
      color: #a16207;
    }

    body.theme-light .pill {
      color: #8a6a00;
      background: rgba(180, 140, 0, 0.1);
      border-color: rgba(180, 140, 0, 0.4);
    }

    body.theme-light .disclaimer {
      color: #555555;
      border-top-color: rgba(180, 140, 0, 0.35);
    }

    body.theme-light .disclaimer strong {
      color: #333333;
    }

    body.theme-light .control-btn,
    body.theme-light .nav-btn {
      color: #8a6a00;
      border-color: #b8960a;
      background: rgba(255, 255, 255, 0.75);
    }

    body.theme-light .control-btn:hover,
    body.theme-light .nav-btn:hover {
      background: rgba(255, 215, 0, 0.35);
    }

    body.theme-light .dropdown-content {
      background: rgba(255, 255, 255, 0.98);
      border-color: #b8960a;
    }

    body.theme-light .dropdown-item {
      color: #1a1a2e;
      border-bottom-color: rgba(180, 140, 0, 0.2);
    }

    body.theme-light .dropdown-item:hover,
    body.theme-light .dropdown-item.active {
      color: #8a6a00;
      background: rgba(255, 215, 0, 0.25);
    }

    @media (max-width: 700px) {
      .asset-body-grid {
        grid-template-columns: 1fr;
      }
    }

    @media (max-width: 600px) {
      .stock-grid {
        grid-template-columns: 1fr;
      }

      .stock-card {
        padding: 4%;
      }

      .category-nav {
        gap: 6px;
        padding: 10px 8px;
      }

      .category-link {
        font-size: 0.8em;
        padding: 6px 10px;
      }

      .asset-banner {
        padding: 4%;
      }

      .asset-banner h2 {
        font-size: 1.35em;
      }

      .asset-price-box {
        width: 100%;
        text-align: left;
      }
    }
  </style>
 </head>
<body>
  <div class="control-panel">
    <button class="control-btn" onclick="shareContent()">📤 แชร์</button>
    <button class="control-btn" onclick="printContent()">🖨️ พิมพ์</button>
    <button class="control-btn" onclick="exportPDF()">📄 ส่งออก PDF</button>
    <div class="dropdown">
      <button class="control-btn" onclick="toggleDropdown('themeDropdown')">🎨 ธีม</button>
      <div id="themeDropdown" class="dropdown-content">
        <div class="dropdown-item active" data-theme="dark" onclick="changeTheme('dark')">🌙 โหมดมืด</div>
        <div class="dropdown-item" data-theme="light" onclick="changeTheme('light')">☀️ โหมดสว่าง</div>
        <div class="dropdown-item" data-theme="blue" onclick="changeTheme('blue')">💙 สีน้ำเงิน</div>
        <div class="dropdown-item" data-theme="green" onclick="changeTheme('green')">💚 สีเขียว</div>
        <div class="dropdown-item" data-theme="purple" onclick="changeTheme('purple')">💜 สีม่วง</div>
      </div>
    </div>
    <div class="dropdown">
      <button class="control-btn" onclick="toggleDropdown('fontDropdown')">🔤 ฟอนต์</button>
      <div id="fontDropdown" class="dropdown-content">
        <div class="dropdown-item active" data-font="Sarabun" onclick="changeFont('Sarabun')">Sarabun</div>
        <div class="dropdown-item" data-font="Prompt" onclick="changeFont('Prompt')">Prompt</div>
        <div class="dropdown-item" data-font="Kanit" onclick="changeFont('Kanit')">Kanit</div>
        <div class="dropdown-item" data-font="Bai Jamjuree" onclick="changeFont('Bai Jamjuree')">Bai Jamjuree</div>
        <div class="dropdown-item" data-font="Mitr" onclick="changeFont('Mitr')">Mitr</div>
      </div>
    </div>
  </div>

  <div id="toast" class="toast"></div>

  <div class="container" id="content">

    <!-- ===================== HEADER ===================== -->
    <div class="header">
      <div class="gold-icon">📊</div>
      <h1 id="main-title">วิเคราะห์ทองคำ (XAUUSD)</h1>
      <div class="navigation-buttons">
        <button class="nav-btn" onclick="previousDay()">◀ วันก่อนหน้า</button>
        <button class="nav-btn" onclick="nextDay()">วันถัดไป ▶</button>
      </div>
      <div class="date" id="analysis-date">ประจำวันพฤหัสบดีที่ 24 ธันวาคม 2569</div>
    </div>

    <!-- ===================== CATEGORY NAV ===================== -->
    <nav class="category-nav" aria-label="หมวดหมู่สินทรัพย์ที่วิเคราะห์">
      <button type="button" class="category-link" data-target="world-section" data-hash="world" onclick="openCategory('world-section')">🌍 ข่าวโลก</button>
      <button type="button" class="category-link" data-target="asset-gold" data-hash="gold" onclick="openCategory('asset-gold')">🟡 ทองคำ (XAUUSD)</button>
      <button type="button" class="category-link" data-target="asset-silver" data-hash="silver" onclick="openCategory('asset-silver')">⚪ โลหะเงิน (XAGUSD)</button>
      <button type="button" class="category-link" data-target="asset-bitcoin" data-hash="bitcoin" onclick="openCategory('asset-bitcoin')">🟠 Bitcoin (BTCUSD)</button>
      <button type="button" class="category-link" data-target="asset-oil" data-hash="oil" onclick="openCategory('asset-oil')">🛢️ น้ำมัน WTI (USOIL)</button>
      <button type="button" class="category-link" data-target="us-stocks-section" data-hash="us-stocks" onclick="openCategory('us-stocks-section')">หุ้นสหรัฐฯ</button>
      <button type="button" class="category-link" data-target="thai-stocks-section" data-hash="thai-stocks" onclick="openCategory('thai-stocks-section')">หุ้นไทย</button>
    </nav>

    <!-- ===================== ASSET 1: GOLD (DAILY) ===================== -->
    <section class="asset-group page-view is-hidden" id="asset-gold">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 1 · โลหะมีค่า — วิเคราะห์รายวัน</div>
          <h2>🟡 ทองคำ (XAUUSD)</h2>
          <p class="asset-desc">ภาพรวมตลาดและปัจจัยมหภาค มุมมองทางเทคนิค แนวรับ–แนวต้าน 3 ระดับ กลยุทธ์การเทรด และสรุปแนวโน้มรายวัน — กดปุ่มวันก่อนหน้า/วันถัดไปด้านบนเพื่อดูข้อมูลต่างวัน</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาอ้างอิง</div>
          <div class="asset-price-value" id="gold-spot-price">$3,630 – $3,635</div>
        </div>
      </div>

    <!-- ===================== DAILY: OVERVIEW ===================== -->
    <div class="overview-section" id="overview-section">
      <h2 class="section-title">💹 <span id="overview-title">ภาพรวมตลาดทองคำและปัจจัยมหภาค</span></h2>
      <div class="highlight-box">
        <p id="overview-text">ทองคำปรับตัวขึ้นเล็กน้อย เคลื่อนไหวใกล้ระดับ $3,630–$3,635 โดยราคาทองคำในประเทศเปิดตลาดปรับขึ้นอยู่ใกล้ระดับ 58,550 บาท ตลาดยังได้รับแรงกดดันจากความคาดหวังการขึ้นดอกเบี้ยของเฟดและราคาน้ำมันที่ยังอยู่ในระดับสูง ซึ่งเพิ่มความกังวลเรื่องเงินเฟ้อ อย่างไรก็ตาม มีแรงซื้อกลับเข้ามาในช่วงเช้าของวันนี้หลังจากราคาลงไปทดสอบแนวต่ำก่อนหน้า และตลาดยังจับตาข้อมูลเศรษฐกิจสหรัฐฯ และทิศทางดอกเบี้ยในระยะถัดไป</p>
      </div>
      <div class="stats-grid" id="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">🥇</div>
          <div class="stat-label">ทองคำโลก (XAUUSD)</div>
          <div class="stat-value">$3,630 – $3,635</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">🇹🇭</div>
          <div class="stat-label">ทองคำในประเทศ (เปิดตลาด)</div>
          <div class="stat-value">ใกล้ 58,550 บาท</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📈</div>
          <div class="stat-label">โอกาสขึ้นดอกเบี้ย ม.ค. 2027</div>
          <div class="stat-value">85%+</div>
        </div>
      </div>
      <ul class="bullet-list" id="overview-bullets">
        <li>ราคาทองคำฟื้นตัวเล็กน้อยหลังปรับลงในช่วงก่อนหน้า เคลื่อนไหวใกล้ระดับ $3,630–$3,635 (เซสชันสูงใกล้ $3,635–$3,638)</li>
        <li>ราคาทองคำในประเทศเปิดตลาดปรับขึ้นอยู่ใกล้ระดับ 58,550 บาท</li>
        <li>ตลาดยังถูกกดดันจากความคาดหวังการขึ้นดอกเบี้ยของเฟด (โอกาสขึ้น 25 bps เดือน ม.ค. 2027 ราว 85%+) หลัง Core PCE ยังสูงกว่าเป้า</li>
        <li>ราคาน้ำมันที่ยังอยู่ในระดับสูงเพิ่มความกังวลเรื่องเงินเฟ้อ แม้ล่าสุดจะปรับฐานลงหลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที</li>
        <li>แรงซื้อกลับเข้ามาในช่วงเช้าของวันนี้ หลังจากราคาลงไปทดสอบแนวต่ำก่อนหน้า</li>
        <li>DXY แข็งค่าใกล้ 106.20 และ Bond Yield สหรัฐฯ 10 ปีราว 5.02% ยังเป็นแรงกดดันหลัก — วันนี้เป็นคริสต์มาสอีฟ สภาพคล่องบาง</li>
      </ul>
    </div>

    <!-- ===================== DAILY: TECHNICAL ===================== -->
    <div class="overview-section" id="technical-section">
      <h2 class="section-title">📊 <span id="technical-title">มุมมองทางเทคนิค</span></h2>
      <div class="highlight-box">
        <p id="technical-text">ราคาทองคำโลกอยู่ใกล้ $3,630–$3,635 แนวรับสำคัญอยู่ที่ $3,600–$3,590 หากหลุดอาจทดสอบ $3,580–$3,550 แนวรับถัดไปอยู่แถว $3,530–$3,500 แนวต้านสำคัญอยู่ที่ $3,650–$3,700 หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750 แนวโน้มระยะสั้นยังแกว่งตัวในกรอบ หลังจากปรับลงแรงก่อนหน้านี้ ราคาพยายามสร้างฐานแต่ยังไม่ทะลุแนวต้านสำคัญ</p>
      </div>
      <ul class="bullet-list" id="technical-bullets">
        <li>ราคาทองคำโลกอยู่ใกล้ระดับ $3,630–$3,635 ฟื้นตัวเล็กน้อยจากโซนต่ำช่วงก่อนหน้า (เซสชันสูงใกล้ $3,635–$3,638)</li>
        <li>แนวรับสำคัญ: $3,600–$3,590 → หากหลุดอาจทดสอบ $3,580–$3,550 → แนวรับถัดไปอยู่แถว $3,530–$3,500</li>
        <li>แนวต้านสำคัญ: $3,650–$3,700 → หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750</li>
        <li>แนวโน้มระยะสั้นยังแกว่งตัวในกรอบ หลังปรับลงแรงก่อนหน้า ราคาพยายามสร้างฐานแต่ยังไม่ทะลุแนวต้านสำคัญ</li>
        <li>ต้องปิดเหนือ $3,650–$3,660 ได้ชัดเจนก่อนจึงจะมองเป็นบวกมากขึ้น ท่ามกลางสภาพคล่องบางช่วงคริสต์มาสอีฟ</li>
      </ul>
    </div>

    <!-- ===================== DAILY: ZONES ===================== -->
    <div class="overview-section" id="zones-section">
      <h2 class="section-title">🧭 <span id="zones-title">Zone สำคัญวันนี้ (ทองคำ XAUUSD)</span></h2>
      <div class="zones-container">
        <div class="zone-card support" id="support-card">
          <div class="zone-title">🟢 <span id="support-title">แนวรับ (BUY ZONE)</span></div>
          <div class="zone-level">
            <div class="zone-price">$3,600 – $3,610</div>
            <div class="zone-description">แนวรับที่ 1 — แนวรับแรกของรอบ (โซน $3,600–$3,590 เป็นแนวรับสำคัญตามรายงานวิเคราะห์)</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$3,570 – $3,580</div>
            <div class="zone-description">แนวรับที่ 2 — หากหลุดแนวแรกจะเสี่ยงทดสอบโซนนี้ ($3,580–$3,550)</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$3,540 – $3,550</div>
            <div class="zone-description">แนวรับที่ 3 — แนวรับถัดไป ($3,530–$3,500) หากแรงขายยังต่อเนื่อง</div>
          </div>
        </div>
        <div class="zone-card resistance" id="resistance-card">
          <div class="zone-title">🔴 <span id="resistance-title">แนวต้าน (SELL ZONE)</span></div>
          <div class="zone-level">
            <div class="zone-price">$3,650 – $3,660</div>
            <div class="zone-description">แนวต้านที่ 1 — ต้องปิดเหนือโซนนี้ได้ชัดเจนเพื่อยืนยันการฟื้นตัว</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$3,680 – $3,700</div>
            <div class="zone-description">แนวต้านที่ 2 — หากผ่านได้มีโอกาสกลับไปทดสอบแนว $3,700–$3,750</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$3,730 – $3,750</div>
            <div class="zone-description">แนวต้านที่ 3 — เป้าหมายถัดไประยะสั้น หากผ่านแนวต้านที่ 2 ได้</div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===================== DAILY: STRATEGY ===================== -->
    <div class="strategy-box" id="strategy-section">
      <h2 class="section-title">🎯 <span id="strategy-title">กลยุทธ์การเทรดวันนี้</span></h2>
      <div class="strategy-main" id="strategy-main">🔄 กลยุทธ์หลัก: Buy on Dip ใกล้แนวรับ หรือ Sell on Strength ใกล้แนวต้าน</div>
      <div class="trade-plan" id="trade-plan">
        <div class="trade-detail">
          <span class="trade-label">โซน Buy on Dip:</span>
          <span class="trade-value">$3,600 – $3,610</span>
        </div>
        <div class="trade-detail">
          <span class="trade-label">โซน Sell on Strength:</span>
          <span class="trade-value">$3,650 – $3,660</span>
        </div>
        <div class="trade-detail">
          <span class="trade-label">Take Profit (TP):</span>
          <span class="trade-value">$3,650 – $3,660 / $3,680 – $3,700</span>
        </div>
        <div class="trade-detail">
          <span class="trade-label">Stop Loss (SL):</span>
          <span class="trade-value">หลุด $3,590 (ฝั่ง Buy)</span>
        </div>
        <div class="trade-detail">
          <span class="trade-label">ความเสี่ยงต่อเทรด:</span>
          <span class="trade-value">≤ 1%</span>
        </div>
      </div>
      <div class="highlight-box">
        <p id="strategy-note">Sideways ถึง mildly bullish ระยะสั้น (หลัง rebound) แต่ยังต้องระมัดระวังจนกว่าจะปิดเหนือ $3,650–$3,660 — ตั้ง Stop Loss แน่น ควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด และระวังความผันผวนจากสภาพคล่องบางช่วงคริสต์มาสอีฟ</p>
      </div>
    </div>

    <!-- ===================== DAILY: SUMMARY ===================== -->
    <div class="overview-section" id="summary-section">
      <h2 class="section-title">💬 <span id="summary-title">สรุปแนวโน้มวันนี้</span></h2>
      <div class="summary-grid" id="summary-grid">
        <div class="summary-item"><strong>🔄 ทิศทางระยะสั้น</strong>
          <p>Sideways ถึง mildly bullish (หลัง rebound) แต่ยังระมัดระวังจนกว่าจะปิดเหนือ $3,650–$3,660</p>
        </div>
        <div class="summary-item"><strong>⛽ ปัจจัยกดดัน</strong>
          <p>Fed คาดขึ้นดอกเบี้ย ม.ค. 2027 ราว 85%+ · DXY 106.20 · US 10Y ~5.02% · ราคาน้ำมันยังสูง</p>
        </div>
        <div class="summary-item"><strong>📊 แนวรับ–แนวต้าน</strong>
          <p>รับ: $3,600–$3,610 / $3,570–$3,580 / $3,540–$3,550 | ต้าน: $3,650–$3,660 / $3,680–$3,700 / $3,730–$3,750</p>
        </div>
        <div class="summary-item"><strong>🧭 กลยุทธ์</strong>
          <p>Buy on dip ใกล้ support หรือ Sell on strength ใกล้ต้าน ตั้ง SL แน่น Risk ≤ 1% ต่อเทรด</p>
        </div>
      </div>
    </div>
    </section>

    <!-- ===================== WEEKLY: WORLD NEWS ===================== -->
    <div class="overview-section page-view" id="world-section">
      <h2 class="section-title">🌍 วิเคราะห์ข่าวและสถานการณ์โลก <span class="section-sub">24 ธันวาคม 2569</span></h2>
      <div class="highlight-box">
        <p>วันคริสต์มาสอีฟปีนี้ ตลาดโลกได้รับข่าวเชิงบวกจากการ<strong>ขยายเวลาสงบศึกการค้าสหรัฐฯ–จีน</strong> ขณะที่ความเสี่ยงทางภูมิรัฐศาสตร์ในตะวันออกกลางและยูเครนยังคงอยู่ แต่สัญญาณจากทรัมป์ช่วยลดแรงกดดันระยะสั้นต่อราคาน้ำมัน — บรรยากาศโดยรวมค่อนข้างสงบลงเล็กน้อยก่อนเทศกาล แต่ยังต้องจับตาการพัฒนาในช่องแคบฮอร์มุซและความเคลื่อนไหวของเฟดต่อไป</p>
      </div>

      <h3 class="sub-title">🔥 ประเด็นการเมืองและภูมิรัฐศาสตร์</h3>
      <div class="news-grid">
        <div class="news-card">
          <h3>🤝 สหรัฐฯ–จีน ขยายเวลาสงบศึกการค้า</h3>
          <p>สหรัฐฯ และจีนตกลงขยายเวลาหยุดยิงทางการค้าออกไปอีก 6 เดือน ถึงวันที่ 10 กรกฎาคม 2570</p>
          <div class="news-impact"><strong>😮 ความรู้สึก:</strong> เป็นข่าวดีต่อตลาดโลกในช่วงสิ้นปี ช่วยลดความกังวลเรื่องสงครามการค้าในระยะสั้น</div>
        </div>
        <div class="news-card">
          <h3>🕊️ ทรัมป์พบนายกฯ อิสราเอลคนใหม่</h3>
          <p>ประธานาธิบดีทรัมป์พบกับนายกรัฐมนตรีอิสราเอล Gadi Eisenkot ที่ Mar-a-Lago</p>
          <p>ทรัมป์ระบุว่า <strong>ไม่มีแผนโจมตีอิหร่านในทันที</strong> แต่ยังเตือนว่าอิหร่าน “อยู่ท้ายเส้นทางแล้ว” และต้องประพฤติตัวดี</p>
          <p>สถานการณ์ช่องแคบฮอร์มุซยังไม่สงบ มีรายงานเรือบรรทุกน้ำมันถูกโจมตีและเกิดเพลิงไหม้ต่อเนื่อง</p>
          <div class="news-impact"><strong>ผลต่อตลาด:</strong> น้ำมันปรับฐานลงหลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที แต่ความเสี่ยงในฮอร์มุซยังหนุน premium อยู่</div>
        </div>
        <div class="news-card">
          <h3>⚔️ สงครามยูเครน</h3>
          <p>รัสเซียโจมตีเคียฟและพื้นที่อื่น ๆ ก่อนเริ่มหยุดยิงช่วงคริสต์มาส มีผู้เสียชีวิตและบาดเจ็บหลายราย รวมถึงเหตุการณ์ที่กระทบที่พักของคณะทูตแคนาดา</p>
          <p>ยูเครนแสดงความพร้อมขยายเวลาหยุดยิงต่อไปได้</p>
        </div>
      </div>

      <h3 class="sub-title">💰 สถานการณ์เศรษฐกิจและตลาด</h3>
      <div class="macro-grid">
        <div class="macro-card">
          <div class="macro-label">Fed และทิศทางดอกเบี้ย</div>
          <div class="macro-value">85%+</div>
          <div class="macro-note">โอกาสขึ้นดอกเบี้ย 25 bps ในเดือน ม.ค. 2027 หลังข้อมูล PCE ยังแสดงเงินเฟ้อเหนียวแน่น · Core PCE ยังสูงกว่าเป้า หนุนมุมมอง hawkish ของ Fed</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Dollar Index (DXY)</div>
          <div class="macro-value">106.20</div>
          <div class="macro-note">แข็งค่าใกล้ 106.20 ยังเป็นปัจจัยกดดันหลักต่อทองคำและเงิน</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">US Treasury Yield 10 ปี</div>
          <div class="macro-value">~5.02%</div>
          <div class="macro-note">ทรงตัวในระดับสูง หนุน real yield และต้นทุนการถือครองทองคำ</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">ภูมิรัฐศาสตร์และความเสี่ยง</div>
          <div class="macro-value">คริสต์มาสอีฟ</div>
          <div class="macro-note">ความเสี่ยงยังมีอยู่ แต่ช่วงวันหยุดสภาพคล่องบาง อาจเกิดการเคลื่อนไหวฉับพลันได้ง่าย</div>
        </div>
      </div>

      <ul class="bullet-list">
        <li><strong>ทองคำ:</strong> เคลื่อนไหวในกรอบประมาณ $3,600–$3,640 หลังจากถูกกดดันหนักในช่วงก่อนหน้า — ปัจจัยหลักยังคงเป็นความคาดหวังดอกเบี้ยเฟด ราคาน้ำมัน และค่าเงินดอลลาร์</li>
        <li><strong>น้ำมัน:</strong> ราคาน้ำมันปรับตัวลงหลังทรัมป์ส่งสัญญาณว่าไม่มีแผนโจมตีอิหร่านในทันที — Brent และ WTI ปรับฐานลงจากระดับสูงก่อนหน้า</li>
        <li><strong>ประเทศไทย:</strong> คณะกรรมการนโยบายการเงิน (กนง.) มีมติเป็นเอกฉันท์คงอัตราดอกเบี้ยนโยบายที่ 1% และปรับคาดการณ์ GDP ปี 2569 ขึ้นเล็กน้อยเป็น 2.5%</li>
        <li><strong>สำหรับนักลงทุน:</strong> บรรยากาศโดยรวมค่อนข้างสงบลงเล็กน้อยก่อนเทศกาล แต่ยังต้องจับตาการพัฒนาในช่องแคบฮอร์มุซและความเคลื่อนไหวของเฟดต่อไป</li>
      </ul>

      <div class="callout" id="weekly-summary">
        <strong>📌 สรุปภาพรวมวันที่ 24 ธันวาคม 2569:</strong> ทองและเงินฟื้นตัวเล็กน้อยในช่วงวันหยุด · Bitcoin ทรงตัวหลัง rebound · น้ำมันปรับฐาน · สภาพคล่องบางจากคริสต์มาสอีฟอาจทำให้ราคาผันผวนได้ง่าย · จับตา DXY และ yield เป็นหลัก · ใช้การจัดการความเสี่ยงอย่างเคร่งครัดเสมอ
      </div>
    </div>

<!-- ===================== ASSET 2: SILVER ===================== -->
    <div class="overview-section asset-section page-view is-hidden" id="asset-silver">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 2 · โลหะมีค่า</div>
          <h2>⚪ โลหะเงิน (XAGUSD) <span class="tag tag-neutral">Sideways–Mildly Bullish</span></h2>
          <p class="asset-desc">ราว $42.00–42.40 ฟื้นตัวจากระดับใกล้ $41 โดยมีแรงซื้อกลับเล็กน้อยในช่วงวันหยุด แต่ยังถูกกดดันจากดอลลาร์แข็ง</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$42.00 – $42.40</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $42.00–42.40 ฟื้นตัวจากระดับใกล้ $41</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>ตามทองและถูกกดดันจากดอลลาร์แข็ง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>ตาม macro เป็นหลัก</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Rebound ระยะสั้น แต่โครงสร้างระยะกลางยังอ่อน</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$41.50 – $41.80</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$40.80 – $41.20</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$40.00 – $40.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$42.80 – $43.20</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43.80 – $44.20</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$45.00 – $45.50</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Sideways ถึง mildly bullish ระยะสั้น
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Buy on dip หรือ Range trade ระวัง volatility จากสภาพคล่องบาง
        </div>
      </div>
    </div>

    <!-- ===================== ASSET 3: BITCOIN ===================== -->
    <div class="overview-section asset-section page-view is-hidden" id="asset-bitcoin">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 3 · คริปโทเคอร์เรนซี</div>
          <h2>🟠 Bitcoin (BTCUSD) <span class="tag tag-neutral">Neutral–Mildly Bullish</span></h2>
          <p class="asset-desc">ราว $47,000–47,150 ทรงตัวหลัง rebound จากโซนต่ำกว่า $45,000 โดยมีแรงซื้อกลับบางส่วนในช่วงวันหยุด</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$47,000 – $47,150</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $47,000–47,150 ทรงตัวหลัง rebound จากโซนต่ำกว่า $45,000</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>Risk sentiment และสภาพคล่องยังมีบทบาท · Macro hawkish ยังเป็นแรงกดดันระยะกลาง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การซื้อขายช่วงวันหยุดบาง</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Consolidate ในกรอบหลัง rebound</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$46,000 – $46,500</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$44,500 – $45,500</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43,000 – $44,000</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$48,000 – $48,500</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$49,500 – $50,500</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$52,000 – $53,000</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Neutral ถึง mildly bullish ระยะสั้น
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Range trade หรือรอ breakout ยืนยัน ใช้ risk ต่ำ
        </div>
      </div>
    </div>

    <!-- ===================== ASSET 4: WTI OIL ===================== -->
    <div class="overview-section asset-section page-view is-hidden" id="asset-oil">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 4 · สินค้าโภคภัณฑ์ (พลังงาน)</div>
          <h2>🛢️ น้ำมันดิบ WTI (USOIL) <span class="tag tag-bear">Sideways–Mildly Bearish</span></h2>
          <p class="asset-desc">ราว $81.10–81.20 ปรับฐานจากระดับใกล้ $84 ก่อนหน้า หลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$81.10 – $81.20</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $81.10–81.20 ปรับฐานจากระดับใกล้ $84 ก่อนหน้า</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>อุปทานและข้อมูลสต็อกยังมีบทบาท</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การปรับฐานหลัง rebound ก่อนหน้า</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Pullback ระยะสั้น แนวโน้มระยะกลางยังอยู่ในกรอบ</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$80.00 – $80.50</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$78.50 – $79.50</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$76.50 – $77.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$82.50 – $83.00</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$84.00 – $84.50</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$86.00 – $87.00</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Sideways ถึง mildly bearish ระยะสั้น (หลัง pullback)
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Sell on strength หรือ Buy on dip ใกล้ support ระวังข่าวสต็อก
        </div>
      </div>
    </div>

    <!-- ===================== WEEKLY: US STOCKS ===================== -->
    <div class="overview-section page-view is-hidden" id="us-stocks-section">
      <h2 class="section-title">🇺🇸 ภาพรวมตลาดหุ้นสหรัฐฯ <span class="section-sub">อัปเดต 24 ธันวาคม 2569 (Christmas Eve)</span></h2>
      <div class="highlight-box">
        <p>วันนี้ <strong>24 ธันวาคม 2569 (Christmas Eve)</strong> ตลาดสหรัฐฯ เปิดปกติแต่ <strong>ปิดเร็วเวลา 13:00 ET</strong> (ประมาณ 01:00 น. ของวันศุกร์ตามเวลาไทย) · วันศุกร์ 25 ธ.ค. ปิดเต็มวัน · คาดว่าปริมาณการซื้อขายจะเบาบางมาก (thin liquidity) อาจทำให้ราคาเคลื่อนไหวผันผวนได้ง่ายขึ้น</p>
      </div>

      <h3 class="sub-title">📊 ผลการซื้อขายวันพุธ 23 ธ.ค. 2569 (วันสุดท้ายที่เปิดเต็มวัน)</h3>
      <div class="day-grid">
        <div class="day-card">
          <div class="day-name">S&amp;P 500 <span class="tag tag-bull">+0.82%</span></div>
          <ul>
            <li>ปิดที่ <strong>7,378.44</strong></li>
            <li>ดีดตัวขึ้นแรงหลังร่วงเมื่อวันอังคาร</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Dow Jones <span class="tag tag-bull">+0.65%</span></div>
          <ul>
            <li>ปิดที่ <strong>50,106.46</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Nasdaq <span class="tag tag-bull">+1.14%</span></div>
          <ul>
            <li>ปิดที่ <strong>25,028.96</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Russell 2000 <span class="tag tag-bull">+0.4~0.5%</span></div>
          <ul>
            <li>ปิดที่ <strong>≈ 2,688.78</strong></li>
          </ul>
        </div>
      </div>

      <h3 class="sub-title">🚀 ปัจจัยหลักที่ผลักดันตลาด</h3>
      <ul class="bullet-list">
        <li><strong>กลุ่มชิปและ AI rebound ชัดเจน:</strong> Nvidia ขึ้นประมาณ +4% หลังร่วงหนักเมื่อวันก่อน</li>
        <li><strong>ข่าวขยายเวลา trade truce สหรัฐฯ–จีน:</strong> ออกไปอีก 6 เดือน ถึงกรกฎาคม 2027</li>
        <li><strong>ราคาน้ำมันปรับตัวลง:</strong> ช่วยหนุนหุ้นสายการบิน</li>
        <li><strong>เงินเฟ้อออกมาสูงกว่าคาด:</strong> แต่ตลาดยังสามารถยืนขึ้นได้</li>
      </ul>

      <h3 class="sub-title">💵 ข้อมูล PCE (เงินเฟ้อที่ Fed ใช้) เดือนพฤศจิกายน 2026</h3>
      <div class="macro-grid">
        <div class="macro-card">
          <div class="macro-label">Headline PCE (YoY)</div>
          <div class="macro-value">+3.8%</div>
          <div class="macro-note">คาดการณ์ 3.7% · รายเดือน +0.1%</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Core PCE (YoY)</div>
          <div class="macro-value">+3.4%</div>
          <div class="macro-note">ไม่รวมอาหารและพลังงาน · สูงสุดในรอบ 3 ปี (คาด 3.3%) · รายเดือน +0.2% (ชะลอตัวจากเดือนก่อน)</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">มุมมองตลาด</div>
          <div class="macro-value">ไม่แย่เกินคาด</div>
          <div class="macro-note">แม้ Core PCE จะสูงขึ้น แต่ตลาดมองว่า “ไม่แย่เกินคาด” จึงยังสามารถดีดตัวได้</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Fed ขึ้นดอกเบี้ย ม.ค. 2027</div>
          <div class="macro-value">80–85%</div>
          <div class="macro-note">ความน่าจะเป็นที่ Fed จะขึ้นดอกเบี้ยต่อในเดือนมกราคม 2027 ยังอยู่ในระดับสูง</div>
        </div>
      </div>

      <h3 class="sub-title">🎄 วันนี้ 24 ธันวาคม 2569 (Christmas Eve)</h3>
      <ul class="bullet-list">
        <li>ตลาด<strong>เปิดปกติ</strong>แต่<strong>ปิดเร็ว</strong>เวลา 13:00 ET (ประมาณ 01:00 น. ของวันศุกร์ตามเวลาไทย)</li>
        <li>วันศุกร์ 25 ธ.ค. ปิดเต็มวัน</li>
        <li>คาดว่าปริมาณการซื้อขายจะเบาบางมาก (thin liquidity) อาจทำให้ราคาเคลื่อนไหวผันผวนได้ง่ายขึ้น</li>
      </ul>

      <div class="callout">
        <strong>📈 สรุปภาพรวมสัปดาห์นี้ (จนถึง 23 ธ.ค.):</strong> S&amp;P 500 ยังบวกประมาณ +1.1% · Dow +1.1% · Nasdaq +0.6% แม้จะมีแรงขายจากกฎหมายควบคุมชิปและข้อมูลเงินเฟ้อ แต่แรงซื้อกลับเข้ามาในกลุ่ม tech/AI ได้ดี
      </div>
    </div>

    <!-- ===================== WEEKLY: THAI STOCKS ===================== -->
    <div class="overview-section page-view is-hidden" id="thai-stocks-section">
      <h2 class="section-title">🇹🇭 อัปเดตตลาดหุ้นไทย <span class="section-sub">24 ธันวาคม 2569</span></h2>
      <div class="highlight-box">
        <p>วันนี้เป็นวันก่อนวันคริสต์มาส ตลาดโลกส่วนใหญ่หยุดทำการ (สหรัฐฯ ยุโรป และเอเชียหลายแห่งปิด) ทำให้วอลุ่มหุ้นไทยคาดว่าจะเบาบางต่อเนื่อง — โบรกเกอร์ส่วนใหญ่มอง SET แกว่งตัวในกรอบแคบ <strong>Sideways ถึง Sideways-Up</strong></p>
      </div>

      <h3 class="sub-title">📊 สภาพตลาดล่าสุด (ข้อมูลถึง 23 ธ.ค.)</h3>
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📉</div>
          <div class="stat-label">SET ปิด (23 ธ.ค.)</div>
          <div class="stat-value">1,453.43 จุด</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📊</div>
          <div class="stat-label">เปลี่ยนแปลง</div>
          <div class="stat-value">-1.23 จุด (-0.08%)</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">💵</div>
          <div class="stat-label">มูลค่าซื้อขาย</div>
          <div class="stat-value">~36,437 ล้านบาท</div>
        </div>
      </div>
      <ul class="bullet-list">
        <li>มูลค่าซื้อขายเบาบางลง · ต่างชาติ<strong>ซื้อสุทธิต่อเนื่อง</strong></li>
        <li>กลุ่มธนาคารยังเป็นแรงหนุนหลัก (KTB, BBL มูลค่าซื้อขายสูง)</li>
      </ul>

      <h3 class="sub-title">🏦 มุมมองโบรกวันนี้ (24 ธ.ค. 69)</h3>
      <div class="day-grid">
        <div class="day-card">
          <div class="day-name">กรุงศรี <span>Sideways/Up</span></div>
          <ul>
            <li>กรอบ <strong>1,440–1,467 จุด</strong></li>
            <li>รับแรงหนุนจากความตึงเครียดการค้าสหรัฐฯ–จีนผ่อนคลาย</li>
            <li>กนง. คงดอกเบี้ย 1% และปรับเพิ่มประมาณการ GDP</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">เอเซีย พลัส <span>วอลุ่มเบาบาง</span></div>
          <ul>
            <li>วอลุ่มเบาบางจากวันหยุดคริสต์มาส</li>
            <li>แนวรับ <strong>1,445–1,448 จุด</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">พาย <span>เน้นกลุ่มในประเทศ</span></div>
          <ul>
            <li>กรอบ <strong>1,440–1,460 จุด</strong></li>
            <li>เน้นกลุ่มในประเทศ</li>
          </ul>
        </div>
      </div>

      <h3 class="sub-title">🏆 หุ้นเด่นที่โบรกชูวันนี้</h3>
      <div class="table-wrap">
        <table class="stock-table">
          <thead>
            <tr>
              <th>โบรก</th>
              <th>หุ้นเด่น</th>
              <th>เหตุผลหลัก</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>กรุงศรี</td>
              <td class="ticker">DELTA, KCE, THAI</td>
              <td>รับอานิสงส์ความกังวล AI CAPEX คลาย + ชิ้นส่วนอิเล็กฯ + การบิน</td>
            </tr>
            <tr>
              <td>เอเซีย พลัส</td>
              <td class="ticker">BBL, CPF, AOT</td>
              <td>Bond Yield ขาขึ้นหนุนแบงก์ + บาทอ่อนหนุนส่งออก + ท่องเที่ยว High Season</td>
            </tr>
            <tr>
              <td>พาย</td>
              <td class="ticker">BBL, SCB</td>
              <td>กลุ่มธนาคาร NIM มีเสถียรภาพ + รายได้ค่าธรรมเนียม</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h3 class="sub-title">🧩 ธีมที่ยังน่าสนใจต่อเนื่อง</h3>
      <div class="pill-row">
        <span class="pill">🏦 กลุ่มธนาคาร (BBL, KTB, KBANK, SCB) — ปันผล + สินเชื่อ</span>
        <span class="pill">📦 กลุ่มส่งออก/อาหาร (CPF, ITC, IVL, SAPPE) — รับบาทอ่อน</span>
        <span class="pill">✈️ กลุ่มท่องเที่ยว (AOT, THAI, CENTEL)</span>
        <span class="pill">🔌 ชิ้นส่วนอิเล็กทรอนิกส์ (DELTA, KCE) — รับธีม AI</span>
      </div>

      <div class="callout">
        <strong>หมายเหตุ:</strong> วอลุ่มเบาบางช่วงคริสต์มาส อาจทำให้ราคาแกว่งได้ง่าย ควรระวังความผันผวนและดูปัจจัยเฉพาะตัวเป็นหลัก
      </div>
    </div>

    <!-- ===================== DISCLAIMER ===================== -->
    <div class="disclaimer">
      <p><strong>รายงานวิเคราะห์ตลาดการเงินประจำวัน วันที่ 24 ธันวาคม 2569 (24 ธันวาคม 2026)</strong></p>
      <p>ข้อมูลราคาและข่าวสารอ้างอิงจากตลาดล่าสุดราววันที่ 24 ธันวาคม 2026 (วันคริสต์มาสอีฟ สภาพคล่องบาง ตลาดปิดเร็วในบางเซสชัน) รายงานนี้เป็นการวิเคราะห์เพื่อการศึกษา ไม่ใช่คำแนะนำการลงทุนหรือการรับประกันผลตอบแทน</p>
    </div>

  </div>
  <!-- ===== Weekly snapshots per date (used by date navigation) ===== -->
  <template id="tpl-world-section-2569-12-24">
      <h2 class="section-title">🌍 วิเคราะห์ข่าวและสถานการณ์โลก <span class="section-sub">24 ธันวาคม 2569</span></h2>
      <div class="highlight-box">
        <p>วันคริสต์มาสอีฟปีนี้ ตลาดโลกได้รับข่าวเชิงบวกจากการ<strong>ขยายเวลาสงบศึกการค้าสหรัฐฯ–จีน</strong> ขณะที่ความเสี่ยงทางภูมิรัฐศาสตร์ในตะวันออกกลางและยูเครนยังคงอยู่ แต่สัญญาณจากทรัมป์ช่วยลดแรงกดดันระยะสั้นต่อราคาน้ำมัน — บรรยากาศโดยรวมค่อนข้างสงบลงเล็กน้อยก่อนเทศกาล แต่ยังต้องจับตาการพัฒนาในช่องแคบฮอร์มุซและความเคลื่อนไหวของเฟดต่อไป</p>
      </div>

      <h3 class="sub-title">🔥 ประเด็นการเมืองและภูมิรัฐศาสตร์</h3>
      <div class="news-grid">
        <div class="news-card">
          <h3>🤝 สหรัฐฯ–จีน ขยายเวลาสงบศึกการค้า</h3>
          <p>สหรัฐฯ และจีนตกลงขยายเวลาหยุดยิงทางการค้าออกไปอีก 6 เดือน ถึงวันที่ 10 กรกฎาคม 2570</p>
          <div class="news-impact"><strong>😮 ความรู้สึก:</strong> เป็นข่าวดีต่อตลาดโลกในช่วงสิ้นปี ช่วยลดความกังวลเรื่องสงครามการค้าในระยะสั้น</div>
        </div>
        <div class="news-card">
          <h3>🕊️ ทรัมป์พบนายกฯ อิสราเอลคนใหม่</h3>
          <p>ประธานาธิบดีทรัมป์พบกับนายกรัฐมนตรีอิสราเอล Gadi Eisenkot ที่ Mar-a-Lago</p>
          <p>ทรัมป์ระบุว่า <strong>ไม่มีแผนโจมตีอิหร่านในทันที</strong> แต่ยังเตือนว่าอิหร่าน “อยู่ท้ายเส้นทางแล้ว” และต้องประพฤติตัวดี</p>
          <p>สถานการณ์ช่องแคบฮอร์มุซยังไม่สงบ มีรายงานเรือบรรทุกน้ำมันถูกโจมตีและเกิดเพลิงไหม้ต่อเนื่อง</p>
          <div class="news-impact"><strong>ผลต่อตลาด:</strong> น้ำมันปรับฐานลงหลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที แต่ความเสี่ยงในฮอร์มุซยังหนุน premium อยู่</div>
        </div>
        <div class="news-card">
          <h3>⚔️ สงครามยูเครน</h3>
          <p>รัสเซียโจมตีเคียฟและพื้นที่อื่น ๆ ก่อนเริ่มหยุดยิงช่วงคริสต์มาส มีผู้เสียชีวิตและบาดเจ็บหลายราย รวมถึงเหตุการณ์ที่กระทบที่พักของคณะทูตแคนาดา</p>
          <p>ยูเครนแสดงความพร้อมขยายเวลาหยุดยิงต่อไปได้</p>
        </div>
      </div>

      <h3 class="sub-title">💰 สถานการณ์เศรษฐกิจและตลาด</h3>
      <div class="macro-grid">
        <div class="macro-card">
          <div class="macro-label">Fed และทิศทางดอกเบี้ย</div>
          <div class="macro-value">85%+</div>
          <div class="macro-note">โอกาสขึ้นดอกเบี้ย 25 bps ในเดือน ม.ค. 2027 หลังข้อมูล PCE ยังแสดงเงินเฟ้อเหนียวแน่น · Core PCE ยังสูงกว่าเป้า หนุนมุมมอง hawkish ของ Fed</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Dollar Index (DXY)</div>
          <div class="macro-value">106.20</div>
          <div class="macro-note">แข็งค่าใกล้ 106.20 ยังเป็นปัจจัยกดดันหลักต่อทองคำและเงิน</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">US Treasury Yield 10 ปี</div>
          <div class="macro-value">~5.02%</div>
          <div class="macro-note">ทรงตัวในระดับสูง หนุน real yield และต้นทุนการถือครองทองคำ</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">ภูมิรัฐศาสตร์และความเสี่ยง</div>
          <div class="macro-value">คริสต์มาสอีฟ</div>
          <div class="macro-note">ความเสี่ยงยังมีอยู่ แต่ช่วงวันหยุดสภาพคล่องบาง อาจเกิดการเคลื่อนไหวฉับพลันได้ง่าย</div>
        </div>
      </div>

      <ul class="bullet-list">
        <li><strong>ทองคำ:</strong> เคลื่อนไหวในกรอบประมาณ $3,600–$3,640 หลังจากถูกกดดันหนักในช่วงก่อนหน้า — ปัจจัยหลักยังคงเป็นความคาดหวังดอกเบี้ยเฟด ราคาน้ำมัน และค่าเงินดอลลาร์</li>
        <li><strong>น้ำมัน:</strong> ราคาน้ำมันปรับตัวลงหลังทรัมป์ส่งสัญญาณว่าไม่มีแผนโจมตีอิหร่านในทันที — Brent และ WTI ปรับฐานลงจากระดับสูงก่อนหน้า</li>
        <li><strong>ประเทศไทย:</strong> คณะกรรมการนโยบายการเงิน (กนง.) มีมติเป็นเอกฉันท์คงอัตราดอกเบี้ยนโยบายที่ 1% และปรับคาดการณ์ GDP ปี 2569 ขึ้นเล็กน้อยเป็น 2.5%</li>
        <li><strong>สำหรับนักลงทุน:</strong> บรรยากาศโดยรวมค่อนข้างสงบลงเล็กน้อยก่อนเทศกาล แต่ยังต้องจับตาการพัฒนาในช่องแคบฮอร์มุซและความเคลื่อนไหวของเฟดต่อไป</li>
      </ul>

      <div class="callout" id="weekly-summary">
        <strong>📌 สรุปภาพรวมวันที่ 24 ธันวาคม 2569:</strong> ทองและเงินฟื้นตัวเล็กน้อยในช่วงวันหยุด · Bitcoin ทรงตัวหลัง rebound · น้ำมันปรับฐาน · สภาพคล่องบางจากคริสต์มาสอีฟอาจทำให้ราคาผันผวนได้ง่าย · จับตา DXY และ yield เป็นหลัก · ใช้การจัดการความเสี่ยงอย่างเคร่งครัดเสมอ
      </div>
    </template>
  <template id="tpl-world-section-2569-12-23">
      <h2 class="section-title">🌍 วิเคราะห์ข่าวและสถานการณ์โลก <span class="section-sub">21–25 ธันวาคม 2569</span></h2>
      <div class="highlight-box">
        <p>ช่วงนี้โลกยังถูกครอบงำด้วย <strong>ความเสี่ยงทางภูมิรัฐศาสตร์ในตะวันออกกลาง</strong> และ <strong>ความคาดหวังนโยบายดอกเบี้ยที่เข้มงวดของเฟด</strong> — การเมือง: ความตึงเครียดอิหร่าน–สหรัฐฯ และสงครามยูเครนยังเป็นตัวขับเคลื่อนหลัก · เศรษฐกิจ: ทองคำถูกกดดันจาก Yield สูงและน้ำมันแพง · ตลาดโดยรวมค่อนข้างระมัดระวังก่อนเทศกาลคริสต์มาสและสิ้นปี</p>
      </div>

      <h3 class="sub-title">🔥 ประเด็นการเมืองและภูมิรัฐศาสตร์</h3>
      <div class="news-grid">
        <div class="news-card">
          <h3>🛢️ ตะวันออกกลาง</h3>
          <p>การโจมตีเรือบรรทุกสินค้าและเรือ LNG ในและใกล้ช่องแคบฮอร์มุซยังเกิดขึ้นต่อเนื่อง</p>
          <p>สหรัฐฯ ยังบังคับใช้การปิดล้อมและตอบโต้ด้วยการสกัดเรือที่พยายามหลบเลี่ยง</p>
          <div class="news-impact"><strong>😮 ผลต่อตลาด:</strong> ความเสี่ยงด้านพลังงานและค่าขนส่งยังสูง ตลาดน้ำมันตอบสนองด้วยราคาที่ปรับตัวขึ้น ส่งผลต่อเงินเฟ้อทั่วโลก</div>
        </div>
        <div class="news-card">
          <h3>⚔️ สงครามยูเครน</h3>
          <p>ยูเครนโจมตีสะพานเคิร์ช (เชื่อมรัสเซีย–ไครเมีย) อีกครั้ง</p>
          <p>ขณะที่รัสเซียยังโจมตีโครงสร้างพื้นฐานของยูเครนอย่างต่อเนื่อง</p>
        </div>
        <div class="news-card">
          <h3>🇮🇱 อิสราเอลและภูมิภาค</h3>
          <p>มีความรุนแรงจากกลุ่มฮิซบอลเลาะห์ในเลบานอน และสถานการณ์กาซายังไม่สงบ</p>
          <p>ทรัมป์มีกำหนดพบนายกฯ อิสราเอลคนใหม่ (Eisenkot) ในเร็ว ๆ นี้</p>
        </div>
        <div class="news-card">
          <h3>🇺🇸 สหรัฐฯ</h3>
          <p>วุฒิสภาผ่านกฎหมายควบคุมการส่งออกชิป AI เข้มงวดขึ้น มุ่งจำกัดการเข้าถึงเทคโนโลยีขั้นสูงของจีน</p>
          <div class="news-impact"><strong>ผลต่อตลาด:</strong> กดดันหุ้นกลุ่มชิปอย่าง NVDA (~-4.6%) และ AMD (-5.8%) เมื่อวันที่ 22 ธ.ค.</div>
        </div>
      </div>

      <h3 class="sub-title">💰 สถานการณ์เศรษฐกิจและตลาด</h3>
      <div class="macro-grid">
        <div class="macro-card">
          <div class="macro-label">Fed Funds effective</div>
          <div class="macro-value">~4.14%</div>
          <div class="macro-note">เจ้าหน้าที่เฟดยังส่งสัญญาณ hawkish จากเงินเฟ้อที่ยังเหนียวแน่น ตลาดให้โอกาสขึ้นดอกเบี้ยเดือน ม.ค. 2027 ราว 80–85%</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Dollar Index (DXY)</div>
          <div class="macro-value">106+</div>
          <div class="macro-note">แข็งค่าใกล้ระดับสูงสุดในรอบหลายเดือน กดดันสินทรัพย์ที่อ้างอิงดอลลาร์</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">US Treasury Yield 10 ปี</div>
          <div class="macro-value">5.00–5.02%</div>
          <div class="macro-note">กลับขึ้นเหนือ 5% และทรงตัวในระดับสูง หนุน real yield และต้นทุนการถือครองทองคำ</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">ตัวเลขและปัจจัยที่ตลาดจับตา</div>
          <div class="macro-value">PCE · GDP · กนง.</div>
          <div class="macro-note">ตัวเลขเงินเฟ้อ PCE สหรัฐฯ (ประมาณ 23 ธ.ค.) และการประชุม กนง. รวมถึงความเสี่ยงภูมิรัฐศาสตร์ที่ยังมีอยู่</div>
        </div>
      </div>

      <ul class="bullet-list">
        <li><strong>ทองคำถูกกดดันหนัก:</strong> ราคาทองคำตลาดโลกปรับตัวลงต่อเนื่อง แตะระดับต่ำสุดในรอบกว่า 3 สัปดาห์ บริเวณ $3,580–$3,600 — ยังอยู่ในโหมดปรับฐานแรง และปี 2569 น่าจะเป็นปีที่ทองคำปรับตัวลงหนักที่สุดนับตั้งแต่ปี 2013</li>
        <li><strong>ปัจจัยหลัก:</strong> ราคาน้ำมันพุ่งจากความเสี่ยงในตะวันออกกลาง → เพิ่มความกังวลเงินเฟ้อ · Bond Yield สหรัฐฯ กลับขึ้นเหนือ 5% · ตลาดคาดการณ์เฟดขึ้นดอกเบี้ยในเดือนมกราคม 2027 สูงมาก (ราว 80–85%)</li>
        <li><strong>น้ำมัน:</strong> Brent และ WTI ปรับตัวขึ้นจากข่าวการโจมตีเรือในช่องแคบฮอร์มุซ แต่ยังมีปัจจัยถ่วงจากอุปทานที่เพิ่มขึ้นบางส่วน</li>
        <li><strong>ตัวเลขสำคัญ:</strong> ตัวเลขเงินเฟ้อ PCE ของสหรัฐฯ (ประมาณวันที่ 23 ธ.ค.) และการประชุมคณะกรรมการนโยบายการเงินของธนาคารแห่งประเทศไทย (กนง.)</li>
        <li><strong>สำหรับนักลงทุนไทย:</strong> ควรจับตาทั้งทิศทางดอกเบี้ยสหรัฐฯ–ไทย และสถานการณ์พลังงานในตะวันออกกลาง เพราะยังส่งผลโดยตรงต่อราคาทองคำ ค่าเงินบาท และบรรยากาศการลงทุนในช่วงสิ้นปี</li>
      </ul>

      <!-- ===================== WEEKLY SUMMARY ===================== -->
      <div class="callout" id="weekly-summary">
        <strong>📌 สรุปภาพรวมช่วง 21–25 ธันวาคม 2569:</strong> ทองและเงินยังถูกกดดันจากดอลลาร์แข็งและ yield สูง · Bitcoin มีการฟื้นตัวบางส่วนหลังปรับฐาน · น้ำมันแข็งแกร่งขึ้นชัดเจน · ช่วงวันหยุดคริสต์มาส (24–25 ธ.ค.) สภาพคล่องบาง อาจเกิดการเคลื่อนไหวฉับพลันได้ง่าย · จับตา DXY, Treasury yields และข้อมูลเงินเฟ้อที่เหลืออยู่ · ใช้การจัดการความเสี่ยงอย่างเคร่งครัดเสมอ
      </div>
    </template>
  <template id="tpl-asset-silver-2569-12-24">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 2 · โลหะมีค่า</div>
          <h2>⚪ โลหะเงิน (XAGUSD) <span class="tag tag-neutral">Sideways–Mildly Bullish</span></h2>
          <p class="asset-desc">ราว $42.00–42.40 ฟื้นตัวจากระดับใกล้ $41 โดยมีแรงซื้อกลับเล็กน้อยในช่วงวันหยุด แต่ยังถูกกดดันจากดอลลาร์แข็ง</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$42.00 – $42.40</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $42.00–42.40 ฟื้นตัวจากระดับใกล้ $41</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>ตามทองและถูกกดดันจากดอลลาร์แข็ง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>ตาม macro เป็นหลัก</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Rebound ระยะสั้น แต่โครงสร้างระยะกลางยังอ่อน</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$41.50 – $41.80</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$40.80 – $41.20</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$40.00 – $40.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$42.80 – $43.20</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43.80 – $44.20</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$45.00 – $45.50</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Sideways ถึง mildly bullish ระยะสั้น
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Buy on dip หรือ Range trade ระวัง volatility จากสภาพคล่องบาง
        </div>
      </div>
    </template>
  <template id="tpl-asset-silver-2569-12-23">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 2 · โลหะมีค่า</div>
          <h2>⚪ โลหะเงิน (XAGUSD) <span class="tag tag-bear">Bearish–Sideways</span></h2>
          <p class="asset-desc">ราว $41.10–42.10 อ่อนแอลงจากระดับใกล้ $42–43 ก่อนหน้า โดยยังถูกกดดันจากดอลลาร์แข็งและโครงสร้างขาลงระยะกลาง</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$41.10 – $42.10</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $41.10–42.10 อ่อนแอลงจากระดับใกล้ $42–43 ก่อนหน้า</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>ตามทองและถูกกดดันจากดอลลาร์แข็ง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>ตาม macro เป็นหลัก</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>โครงสร้างยังอ่อนแอ อยู่ในแนวโน้มขาลงระยะกลาง</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$40.70 – $41.00</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$40.00 – $40.50</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$38.50 – $39.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$42.00 – $42.50</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43.00 – $43.50</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$44.50 – $45.50</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Bearish ถึง Sideways ระยะสั้น
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Sell on strength ใกล้ต้าน หรือ Buy on dip ใกล้ support ที่แข็งแรง ระวัง volatility
        </div>
      </div>
    </template>
  <template id="tpl-asset-bitcoin-2569-12-24">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 3 · คริปโทเคอร์เรนซี</div>
          <h2>🟠 Bitcoin (BTCUSD) <span class="tag tag-neutral">Neutral–Mildly Bullish</span></h2>
          <p class="asset-desc">ราว $47,000–47,150 ทรงตัวหลัง rebound จากโซนต่ำกว่า $45,000 โดยมีแรงซื้อกลับบางส่วนในช่วงวันหยุด</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$47,000 – $47,150</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $47,000–47,150 ทรงตัวหลัง rebound จากโซนต่ำกว่า $45,000</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>Risk sentiment และสภาพคล่องยังมีบทบาท · Macro hawkish ยังเป็นแรงกดดันระยะกลาง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การซื้อขายช่วงวันหยุดบาง</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Consolidate ในกรอบหลัง rebound</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$46,000 – $46,500</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$44,500 – $45,500</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43,000 – $44,000</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$48,000 – $48,500</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$49,500 – $50,500</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$52,000 – $53,000</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Neutral ถึง mildly bullish ระยะสั้น
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Range trade หรือรอ breakout ยืนยัน ใช้ risk ต่ำ
        </div>
      </div>
    </template>
  <template id="tpl-asset-bitcoin-2569-12-23">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 3 · คริปโทเคอร์เรนซี</div>
          <h2>🟠 Bitcoin (BTCUSD) <span class="tag tag-neutral">Neutral–Mildly Bullish</span></h2>
          <p class="asset-desc">ผันผวนสูง ราคาแกว่งที่ $44,900–45,000 (21 ธ.ค.) แล้วฟื้นตัวแรงขึ้นไปใกล้ $47,600–48,500 (22 ธ.ค.)</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$47,600 – $48,500</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ผันผวนสูง ราว $44,900–45,000 (21 ธ.ค.) แล้วฟื้นตัวแรงขึ้นไปใกล้ $47,600–48,500 (22 ธ.ค.)</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>Risk sentiment และสภาพคล่องยังเป็นปัจจัยหลัก · Macro hawkish ยังกดดันระยะกลาง</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การฟื้นตัวของ risk assets บางส่วนในช่วงวันหยุด</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Rebound จากโซนต่ำ แต่ยังอยู่ในโครงสร้างปรับฐานระยะกลาง</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$45,000 – $45,500</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$43,500 – $44,500</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$42,000 – $43,000</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$48,500 – $49,500</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$50,500 – $51,500</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$53,000 – $55,000</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Neutral ถึง mildly bullish ระยะสั้น (หลัง rebound) แต่ระยะกลางยังระมัดระวัง
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Range trade หรือรอ breakout ยืนยัน ใช้ risk ต่ำ
        </div>
      </div>
    </template>
  <template id="tpl-asset-oil-2569-12-24">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 4 · สินค้าโภคภัณฑ์ (พลังงาน)</div>
          <h2>🛢️ น้ำมันดิบ WTI (USOIL) <span class="tag tag-bear">Sideways–Mildly Bearish</span></h2>
          <p class="asset-desc">ราว $81.10–81.20 ปรับฐานจากระดับใกล้ $84 ก่อนหน้า หลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$81.10 – $81.20</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>ราว $81.10–81.20 ปรับฐานจากระดับใกล้ $84 ก่อนหน้า</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>อุปทานและข้อมูลสต็อกยังมีบทบาท</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การปรับฐานหลัง rebound ก่อนหน้า</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Pullback ระยะสั้น แนวโน้มระยะกลางยังอยู่ในกรอบ</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$80.00 – $80.50</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$78.50 – $79.50</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$76.50 – $77.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$82.50 – $83.00</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$84.00 – $84.50</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$86.00 – $87.00</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Sideways ถึง mildly bearish ระยะสั้น (หลัง pullback)
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Sell on strength หรือ Buy on dip ใกล้ support ระวังข่าวสต็อก
        </div>
      </div>
    </template>
  <template id="tpl-asset-oil-2569-12-23">
      <div class="asset-banner">
        <div class="asset-banner-main">
          <div class="asset-id">สินทรัพย์ที่ 4 · สินค้าโภคภัณฑ์ (พลังงาน)</div>
          <h2>🛢️ น้ำมันดิบ WTI (USOIL) <span class="tag tag-bull">Mildly Bullish</span></h2>
          <p class="asset-desc">แข็งแกร่งขึ้นจากราว $81.8 (21 ธ.ค.) ขึ้นไปใกล้ $84.3–84.5 (22 ธ.ค.) หนุนโดยความเสี่ยงด้านอุปทานในตะวันออกกลาง</p>
        </div>
        <div class="asset-price-box">
          <div class="asset-price-label">ราคาปัจจุบัน</div>
          <div class="asset-price-value">$84.3 – $84.5</div>
        </div>
      </div>

      <div class="asset-body-grid">
        <div class="asset-info-card">
          <h4>💹 ภาพรวมตลาดและราคาปัจจุบัน</h4>
          <p>แข็งแกร่งขึ้น ราว $81.8 (21 ธ.ค.) แล้วปรับขึ้นไปใกล้ $84.3–84.5 (22 ธ.ค.)</p>
        </div>
        <div class="asset-info-card">
          <h4>🌍 ปัจจัยพื้นฐานที่มีผลต่อราคา</h4>
          <p>อุปทานและข้อมูลสต็อกยังมีบทบาท · ความเสี่ยงภูมิรัฐศาสตร์ให้ premium บางส่วน</p>
        </div>
        <div class="asset-info-card">
          <h4>📌 ข่าวเศรษฐกิจและเหตุการณ์สำคัญ</h4>
          <p>การฟื้นตัวของราคาน้ำมันในช่วงกลางสัปดาห์</p>
        </div>
        <div class="asset-info-card">
          <h4>📊 วิเคราะห์ทางเทคนิค</h4>
          <p>Rebound จาก low กลางเดือน แนวโน้มระยะสั้นดีขึ้น</p>
        </div>
      </div>

      <div class="zones-container">
        <div class="zone-card support">
          <div class="zone-title">🟢 แนวรับ 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$82.50 – $83.00</div>
            <div class="zone-description">แนวรับที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$81.00 – $81.50</div>
            <div class="zone-description">แนวรับที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$79.50 – $80.50</div>
            <div class="zone-description">แนวรับที่ 3</div>
          </div>
        </div>
        <div class="zone-card resistance">
          <div class="zone-title">🔴 แนวต้าน 3 ระดับ</div>
          <div class="zone-level">
            <div class="zone-price">$85.00 – $85.50</div>
            <div class="zone-description">แนวต้านที่ 1</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$86.50 – $87.50</div>
            <div class="zone-description">แนวต้านที่ 2</div>
          </div>
          <div class="zone-level">
            <div class="zone-price">$89.00 – $90.00</div>
            <div class="zone-description">แนวต้านที่ 3</div>
          </div>
        </div>
      </div>

      <div class="asset-outlook-grid">
        <div class="callout">
          <strong>🎯 มุมมองและทิศทางตลาด:</strong> Mildly bullish ระยะสั้น หากรักษาโมเมนตัมได้
        </div>
        <div class="callout">
          <strong>🧭 กลยุทธ์การลงทุนระยะสั้น:</strong> Buy on dip ใกล้ support หรือ hold ระวังข่าวสต็อกและ geopolitics
        </div>
      </div>
    </template>
  <template id="tpl-us-stocks-section-2569-12-24">
      <h2 class="section-title">🇺🇸 ภาพรวมตลาดหุ้นสหรัฐฯ <span class="section-sub">อัปเดต 24 ธันวาคม 2569 (Christmas Eve)</span></h2>
      <div class="highlight-box">
        <p>วันนี้ <strong>24 ธันวาคม 2569 (Christmas Eve)</strong> ตลาดสหรัฐฯ เปิดปกติแต่ <strong>ปิดเร็วเวลา 13:00 ET</strong> (ประมาณ 01:00 น. ของวันศุกร์ตามเวลาไทย) · วันศุกร์ 25 ธ.ค. ปิดเต็มวัน · คาดว่าปริมาณการซื้อขายจะเบาบางมาก (thin liquidity) อาจทำให้ราคาเคลื่อนไหวผันผวนได้ง่ายขึ้น</p>
      </div>

      <h3 class="sub-title">📊 ผลการซื้อขายวันพุธ 23 ธ.ค. 2569 (วันสุดท้ายที่เปิดเต็มวัน)</h3>
      <div class="day-grid">
        <div class="day-card">
          <div class="day-name">S&amp;P 500 <span class="tag tag-bull">+0.82%</span></div>
          <ul>
            <li>ปิดที่ <strong>7,378.44</strong></li>
            <li>ดีดตัวขึ้นแรงหลังร่วงเมื่อวันอังคาร</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Dow Jones <span class="tag tag-bull">+0.65%</span></div>
          <ul>
            <li>ปิดที่ <strong>50,106.46</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Nasdaq <span class="tag tag-bull">+1.14%</span></div>
          <ul>
            <li>ปิดที่ <strong>25,028.96</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">Russell 2000 <span class="tag tag-bull">+0.4~0.5%</span></div>
          <ul>
            <li>ปิดที่ <strong>≈ 2,688.78</strong></li>
          </ul>
        </div>
      </div>

      <h3 class="sub-title">🚀 ปัจจัยหลักที่ผลักดันตลาด</h3>
      <ul class="bullet-list">
        <li><strong>กลุ่มชิปและ AI rebound ชัดเจน:</strong> Nvidia ขึ้นประมาณ +4% หลังร่วงหนักเมื่อวันก่อน</li>
        <li><strong>ข่าวขยายเวลา trade truce สหรัฐฯ–จีน:</strong> ออกไปอีก 6 เดือน ถึงกรกฎาคม 2027</li>
        <li><strong>ราคาน้ำมันปรับตัวลง:</strong> ช่วยหนุนหุ้นสายการบิน</li>
        <li><strong>เงินเฟ้อออกมาสูงกว่าคาด:</strong> แต่ตลาดยังสามารถยืนขึ้นได้</li>
      </ul>

      <h3 class="sub-title">💵 ข้อมูล PCE (เงินเฟ้อที่ Fed ใช้) เดือนพฤศจิกายน 2026</h3>
      <div class="macro-grid">
        <div class="macro-card">
          <div class="macro-label">Headline PCE (YoY)</div>
          <div class="macro-value">+3.8%</div>
          <div class="macro-note">คาดการณ์ 3.7% · รายเดือน +0.1%</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Core PCE (YoY)</div>
          <div class="macro-value">+3.4%</div>
          <div class="macro-note">ไม่รวมอาหารและพลังงาน · สูงสุดในรอบ 3 ปี (คาด 3.3%) · รายเดือน +0.2% (ชะลอตัวจากเดือนก่อน)</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">มุมมองตลาด</div>
          <div class="macro-value">ไม่แย่เกินคาด</div>
          <div class="macro-note">แม้ Core PCE จะสูงขึ้น แต่ตลาดมองว่า “ไม่แย่เกินคาด” จึงยังสามารถดีดตัวได้</div>
        </div>
        <div class="macro-card">
          <div class="macro-label">Fed ขึ้นดอกเบี้ย ม.ค. 2027</div>
          <div class="macro-value">80–85%</div>
          <div class="macro-note">ความน่าจะเป็นที่ Fed จะขึ้นดอกเบี้ยต่อในเดือนมกราคม 2027 ยังอยู่ในระดับสูง</div>
        </div>
      </div>

      <h3 class="sub-title">🎄 วันนี้ 24 ธันวาคม 2569 (Christmas Eve)</h3>
      <ul class="bullet-list">
        <li>ตลาด<strong>เปิดปกติ</strong>แต่<strong>ปิดเร็ว</strong>เวลา 13:00 ET (ประมาณ 01:00 น. ของวันศุกร์ตามเวลาไทย)</li>
        <li>วันศุกร์ 25 ธ.ค. ปิดเต็มวัน</li>
        <li>คาดว่าปริมาณการซื้อขายจะเบาบางมาก (thin liquidity) อาจทำให้ราคาเคลื่อนไหวผันผวนได้ง่ายขึ้น</li>
      </ul>

      <div class="callout">
        <strong>📈 สรุปภาพรวมสัปดาห์นี้ (จนถึง 23 ธ.ค.):</strong> S&amp;P 500 ยังบวกประมาณ +1.1% · Dow +1.1% · Nasdaq +0.6% แม้จะมีแรงขายจากกฎหมายควบคุมชิปและข้อมูลเงินเฟ้อ แต่แรงซื้อกลับเข้ามาในกลุ่ม tech/AI ได้ดี
      </div>
    </template>
  <template id="tpl-us-stocks-section-2569-12-23">
      <h2 class="section-title">🇺🇸 ภาพรวมตลาดหุ้นสหรัฐฯ <span class="section-sub">สัปดาห์ 21–25 ธันวาคม 2569 (อัปเดตถึงเช้าวันที่ 23 ธ.ค.)</span></h2>
      <div class="highlight-box">
        <p>สัปดาห์นี้เป็นช่วง <strong>holiday-shortened</strong> — ปิดเร็ววันพฤหัสบดี 24 ธ.ค. เวลา 13:00 ET และปิดเต็มวันศุกร์ 25 ธ.ค. (คริสต์มาส) สภาพคล่องต่ำกว่าปกติ และมีจุดสำคัญคือข้อมูล <strong>PCE</strong> (ตัวชี้วัดเงินเฟ้อที่ Fed ใช้) ในวันพุธ 23 ธ.ค.</p>
      </div>

      <h3 class="sub-title">📊 สรุปผลการซื้อขายล่าสุด</h3>
      <div class="day-grid">
        <div class="day-card">
          <div class="day-name">สัปดาห์ก่อน <span>จบ 18 ธ.ค.</span></div>
          <ul>
            <li><strong>S&amp;P 500 +3.35%</strong></li>
            <li><strong>Nasdaq +5.52%</strong></li>
            <li><strong>Dow +1.21%</strong></li>
            <li>Rebound แรง นำโดยกลุ่ม Technology/AI หลังปรับฐานหนักก่อนหน้า</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">จันทร์ 21 ธ.ค. <span class="tag tag-bull">S&amp;P +0.66%</span></div>
          <ul>
            <li>ต่อเนื่องขึ้นเป็นวันที่ 4 ติดต่อกัน</li>
            <li>S&amp;P 500 +0.66% ปิด 7,349.16</li>
            <li>Dow +0.45% ปิด 49,799.83</li>
            <li>Nasdaq +0.52% ปิด 25,017.28</li>
            <li>นำโดย megacaps: Alphabet, Meta, Apple, Microsoft, Broadcom</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">อังคาร 22 ธ.ค. <span class="tag tag-bear">S&amp;P -0.42%</span></div>
          <ul>
            <li>หยุด streak: S&amp;P 500 -0.42% ปิดประมาณ 7,318</li>
            <li>Nasdaq -1.08% ปิด 24,746</li>
            <li>Dow เกือบนิ่ง</li>
            <li>กลุ่มชิปร่วงแรง: NVDA ~-4.6%, AMD -5.8%</li>
            <li>สาเหตุ: กฎหมายควบคุมการส่งออกชิป AI ผ่านสภา + S&amp;P Global ปรับลดเรตติ้ง Nvidia เป็น AA−</li>
          </ul>
        </div>
      </div>

      <h3 class="sub-title">🧩 ธีมหลักของสัปดาห์</h3>
      <ul class="bullet-list">
        <li><strong>PCE + GDP วันพุธ 23 ธ.ค.:</strong> เป็นตัวแปรสำคัญ ถ้าเงินเฟ้อสูงกว่าคาด อาจกดดันตลาดและหนุนการคาดการณ์ขึ้นดอกเบี้ยเพิ่มในต้นปี 2027 (10-year yield กลับขึ้นเหนือ 5%)</li>
        <li><strong>AI/chip ยังผันผวนสูง:</strong> จากประเด็น export controls และการสอบสวน Nvidia</li>
        <li><strong>น้ำมันขึ้นจากสถานการณ์ตะวันออกกลาง:</strong> ช่วยกลุ่ม Energy</li>
        <li><strong>Santa Claus rally window:</strong> เริ่มจากวันคริสต์มาสอีฟ (24 ธ.ค. – ต้น ม.ค.) แต่สภาพคล่องบางอาจทำให้เคลื่อนไหวรุนแรงได้</li>
      </ul>
      <div class="callout">
        ตลาดโดยรวมยังอยู่ในโหมดผสม: rebound จาก tech ยังมีแรง แต่ความกังวลดอกเบี้ย + กฎระเบียบ AI ทำให้เกิดการพักตัวบ่อย
      </div>

      <h3 class="sub-title">🏆 10 หุ้นอเมริกาน่าสนใจในช่วงนี้</h3>
      <p class="text-muted">เลือกจากธีมที่ยังมี momentum หรือ rebound potential ท่ามกลางความผันผวน (ไม่ใช่คำแนะนำการลงทุน)</p>
      <div class="stock-grid">
        <div class="stock-card">
          <div class="stock-rank">1</div>
          <div class="stock-info">
            <h4>NVIDIA <span>NVDA</span></h4>
            <p>ยังเป็นตัวชี้วัดหลักของ AI แม้ถูกกดดันจากข่าว export และเรตติ้ง แต่ fundamentals ยังแข็ง</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">2</div>
          <div class="stock-info">
            <h4>Broadcom <span>AVGO</span></h4>
            <p>Custom AI chips และ networking ที่เกี่ยวข้องกับ data center แข็งแรง</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">3</div>
          <div class="stock-info">
            <h4>Micron <span>MU</span></h4>
            <p>Memory/HBM สำหรับ AI ยังเป็น bottleneck สำคัญ</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">4</div>
          <div class="stock-info">
            <h4>Advanced Micro Devices <span>AMD</span></h4>
            <p>คู่แข่ง GPU ที่มักเคลื่อนไหวแรงตาม sentiment กลุ่ม chip</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">5</div>
          <div class="stock-info">
            <h4>Alphabet <span>GOOGL</span></h4>
            <p>Megacap ที่ช่วยพยุงตลาดในวันที่ chip อ่อน</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">6</div>
          <div class="stock-info">
            <h4>Microsoft <span>MSFT</span></h4>
            <p>Cloud + AI exposure คุณภาพสูง</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">7</div>
          <div class="stock-info">
            <h4>Eli Lilly <span>LLY</span></h4>
            <p>Healthcare growth ที่ทนต่อแรงขาย tech ได้ดีกว่า</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">8</div>
          <div class="stock-info">
            <h4>Apple <span>AAPL</span></h4>
            <p>หุ้นใหญ่ที่ช่วยหนุนดัชนีในช่วง holiday</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">9</div>
          <div class="stock-info">
            <h4>Chevron <span>CVX</span></h4>
            <p>กลุ่ม Energy — น้ำมันขึ้นจากความเสี่ยงด้านอุปทาน</p>
          </div>
        </div>
        <div class="stock-card">
          <div class="stock-rank">10</div>
          <div class="stock-info">
            <h4>Vertiv <span>VRT</span></h4>
            <p>หุ้น data center infrastructure — ธีม power/cooling สำหรับ AI ยังน่าสนใจในระยะกลาง</p>
          </div>
        </div>
      </div>

      <div class="callout">
        <strong>สรุปสั้น ๆ:</strong> สัปดาห์นี้สั้นและผันผวนสูง โดยเฉพาะหลัง PCE วันพุธ หากข้อมูลเงินเฟ้อผ่อนคลาย อาจเห็นแรงซื้อกลับเข้า tech/AI อีกครั้ง แต่ถ้าแรงกดดันดอกเบี้ยยังอยู่ กลุ่ม defensive และ energy อาจทนได้ดีกว่า ควรระวังสภาพคล่องต่ำในช่วงคริสต์มาส
      </div>
    </template>
  <template id="tpl-thai-stocks-section-2569-12-24">
      <h2 class="section-title">🇹🇭 อัปเดตตลาดหุ้นไทย <span class="section-sub">24 ธันวาคม 2569</span></h2>
      <div class="highlight-box">
        <p>วันนี้เป็นวันก่อนวันคริสต์มาส ตลาดโลกส่วนใหญ่หยุดทำการ (สหรัฐฯ ยุโรป และเอเชียหลายแห่งปิด) ทำให้วอลุ่มหุ้นไทยคาดว่าจะเบาบางต่อเนื่อง — โบรกเกอร์ส่วนใหญ่มอง SET แกว่งตัวในกรอบแคบ <strong>Sideways ถึง Sideways-Up</strong></p>
      </div>

      <h3 class="sub-title">📊 สภาพตลาดล่าสุด (ข้อมูลถึง 23 ธ.ค.)</h3>
      <div class="stats-grid">
        <div class="stat-card">
          <div class="stat-icon">📉</div>
          <div class="stat-label">SET ปิด (23 ธ.ค.)</div>
          <div class="stat-value">1,453.43 จุด</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">📊</div>
          <div class="stat-label">เปลี่ยนแปลง</div>
          <div class="stat-value">-1.23 จุด (-0.08%)</div>
        </div>
        <div class="stat-card">
          <div class="stat-icon">💵</div>
          <div class="stat-label">มูลค่าซื้อขาย</div>
          <div class="stat-value">~36,437 ล้านบาท</div>
        </div>
      </div>
      <ul class="bullet-list">
        <li>มูลค่าซื้อขายเบาบางลง · ต่างชาติ<strong>ซื้อสุทธิต่อเนื่อง</strong></li>
        <li>กลุ่มธนาคารยังเป็นแรงหนุนหลัก (KTB, BBL มูลค่าซื้อขายสูง)</li>
      </ul>

      <h3 class="sub-title">🏦 มุมมองโบรกวันนี้ (24 ธ.ค. 69)</h3>
      <div class="day-grid">
        <div class="day-card">
          <div class="day-name">กรุงศรี <span>Sideways/Up</span></div>
          <ul>
            <li>กรอบ <strong>1,440–1,467 จุด</strong></li>
            <li>รับแรงหนุนจากความตึงเครียดการค้าสหรัฐฯ–จีนผ่อนคลาย</li>
            <li>กนง. คงดอกเบี้ย 1% และปรับเพิ่มประมาณการ GDP</li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">เอเซีย พลัส <span>วอลุ่มเบาบาง</span></div>
          <ul>
            <li>วอลุ่มเบาบางจากวันหยุดคริสต์มาส</li>
            <li>แนวรับ <strong>1,445–1,448 จุด</strong></li>
          </ul>
        </div>
        <div class="day-card">
          <div class="day-name">พาย <span>เน้นกลุ่มในประเทศ</span></div>
          <ul>
            <li>กรอบ <strong>1,440–1,460 จุด</strong></li>
            <li>เน้นกลุ่มในประเทศ</li>
          </ul>
        </div>
      </div>

      <h3 class="sub-title">🏆 หุ้นเด่นที่โบรกชูวันนี้</h3>
      <div class="table-wrap">
        <table class="stock-table">
          <thead>
            <tr>
              <th>โบรก</th>
              <th>หุ้นเด่น</th>
              <th>เหตุผลหลัก</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>กรุงศรี</td>
              <td class="ticker">DELTA, KCE, THAI</td>
              <td>รับอานิสงส์ความกังวล AI CAPEX คลาย + ชิ้นส่วนอิเล็กฯ + การบิน</td>
            </tr>
            <tr>
              <td>เอเซีย พลัส</td>
              <td class="ticker">BBL, CPF, AOT</td>
              <td>Bond Yield ขาขึ้นหนุนแบงก์ + บาทอ่อนหนุนส่งออก + ท่องเที่ยว High Season</td>
            </tr>
            <tr>
              <td>พาย</td>
              <td class="ticker">BBL, SCB</td>
              <td>กลุ่มธนาคาร NIM มีเสถียรภาพ + รายได้ค่าธรรมเนียม</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h3 class="sub-title">🧩 ธีมที่ยังน่าสนใจต่อเนื่อง</h3>
      <div class="pill-row">
        <span class="pill">🏦 กลุ่มธนาคาร (BBL, KTB, KBANK, SCB) — ปันผล + สินเชื่อ</span>
        <span class="pill">📦 กลุ่มส่งออก/อาหาร (CPF, ITC, IVL, SAPPE) — รับบาทอ่อน</span>
        <span class="pill">✈️ กลุ่มท่องเที่ยว (AOT, THAI, CENTEL)</span>
        <span class="pill">🔌 ชิ้นส่วนอิเล็กทรอนิกส์ (DELTA, KCE) — รับธีม AI</span>
      </div>

      <div class="callout">
        <strong>หมายเหตุ:</strong> วอลุ่มเบาบางช่วงคริสต์มาส อาจทำให้ราคาแกว่งได้ง่าย ควรระวังความผันผวนและดูปัจจัยเฉพาะตัวเป็นหลัก
      </div>
    </template>
  <template id="tpl-thai-stocks-section-2569-12-23">
      <h2 class="section-title">🇹🇭 10 หุ้นไทยที่น่าสนใจ <span class="section-sub">ปลาย ธ.ค. 2569</span></h2>
      <div class="highlight-box">
        <p>จากบทวิเคราะห์โบรกเกอร์ล่าสุด (กรุงศรี, เอเซีย พลัส, กสิกรไทย, CGSI, ทรีนีตี้, บัวหลวง ฯลฯ) เน้น <strong>Selective Buy</strong> เพราะ SET แกว่ง Sideways/Sideways-Up ราว 1,440–1,470 จุด มีแรงหนุนจาก Window Dressing / Santa Rally ปลายปี + ความหวังมาตรการ TISA แต่ยังมีแรงกดดันจาก Bond Yield สหรัฐฯ สูงและเศรษฐกิจโตต่ำ</p>
      </div>

      <div class="pill-row">
        <span class="pill">🏦 ธนาคาร: สินเชื่อโต + ปันผลสูง</span>
        <span class="pill">💰 ปันผลสูง / Defensive</span>
        <span class="pill">✈️ ท่องเที่ยว High Season</span>
        <span class="pill">🏭 นิคมฯ / โครงสร้างพื้นฐาน</span>
        <span class="pill">⭐ หุ้นที่มีปัจจัยเฉพาะตัว</span>
      </div>

      <div class="table-wrap">
        <table class="stock-table">
          <thead>
            <tr>
              <th>อันดับ</th>
              <th>หุ้น</th>
              <th>เหตุผลหลักที่น่าสนใจช่วงนี้</th>
              <th>โบรกที่แนะนำบ่อย</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td class="ticker">KTB</td>
              <td>สินเชื่อโตเด่น (สะสม 11 เดือน +7.9% สูงสุดกลุ่ม), NIM ดีขึ้น, ปันผลน่าสนใจ, ราคาเป้าหมายสูง</td>
              <td class="brokers">กรุงศรี, กสิกรไทย, หลายสำนัก</td>
            </tr>
            <tr>
              <td>2</td>
              <td class="ticker">BBL</td>
              <td>สินเชื่อ พ.ย. โตสูงสุดกลุ่ม (+4.4%), โอกาสกำไร Q4 ดี, ปันผล</td>
              <td class="brokers">กรุงศรี</td>
            </tr>
            <tr>
              <td>3</td>
              <td class="ticker">KBANK</td>
              <td>ปันผลสูง (Yield &gt;4%), กำไรโต 5–7%, Valuation ถูก (PBV ต่ำ), รับอานิสงส์ลงทุนในประเทศ</td>
              <td class="brokers">กรุงศรี, ทรีนีตี้</td>
            </tr>
            <tr>
              <td>4</td>
              <td class="ticker">KKP</td>
              <td>ปันผลสูง (Yield &gt;4–6%), กำไรปี 69 โตแรง, ธีม Wealth + สินเชื่อยานยนต์</td>
              <td class="brokers">กรุงศรี, ASL, หลายสำนัก</td>
            </tr>
            <tr>
              <td>5</td>
              <td class="ticker">AOT</td>
              <td>High Season ท่องเที่ยว, ผู้โดยสารโต, โอกาสปรับ PSC ปี 70, หลัง XD</td>
              <td class="brokers">เอเซีย พลัส, ASL, หลายสำนัก</td>
            </tr>
            <tr>
              <td>6</td>
              <td class="ticker">WHA</td>
              <td>นิคมอุตสาหกรรม, ธีมลงทุนใหม่ + ปันผล, หุ้นเด่นประจำวันหลายครั้ง</td>
              <td class="brokers">กรุงศรี, ฟิลลิป</td>
            </tr>
            <tr>
              <td>7</td>
              <td class="ticker">CPALL / CPAXT</td>
              <td>Defensive ค้าปลีก, ต้นทุนน้ำมันลดช่วย, ปันผล + ปัจจัยเฉพาะตัว</td>
              <td class="brokers">กรุงศรี, ทรีนีตี้, บัวหลวง</td>
            </tr>
            <tr>
              <td>8</td>
              <td class="ticker">ADVANC / TRUE</td>
              <td>ปันผลสูงกลุ่ม ICT, กระแสเงินสดดี, Bond Yield ลดช่วย Valuation</td>
              <td class="brokers">ทรีนีตี้, เอเซีย พลัส</td>
            </tr>
            <tr>
              <td>9</td>
              <td class="ticker">BCH / BDMS</td>
              <td>Healthcare Defensive, ปันผล + กำไรเติบโตด้วยตัวเอง</td>
              <td class="brokers">เอเซีย พลัส, ทรีนีตี้</td>
            </tr>
            <tr>
              <td>10</td>
              <td class="ticker">GULF / GPSC หรือ BEM</td>
              <td>โรงไฟฟ้า (ต้นทุนพลังงาน), หรือ BEM (นโยบายค่าโดยสารร่วม + ต้นทุนลด)</td>
              <td class="brokers">หลายสำนัก (GULF/GPSC), กสิกรไทย (BEM)</td>
            </tr>
          </tbody>
        </table>
      </div>

      <h3 class="sub-title">📌 สรุปตามธีม</h3>
      <ul class="bullet-list">
        <li><strong>เน้นปันผล + ธนาคาร:</strong> KTB, KBANK, KKP, BBL — เหมาะช่วงปลายปีที่นักลงทุนสะสมรับปันผลและ TISA</li>
        <li><strong>ท่องเที่ยว/โครงสร้างพื้นฐาน:</strong> AOT, WHA, BEM</li>
        <li><strong>Defensive:</strong> CPALL/CPAXT, กลุ่มโรงพยาบาล, ADVANC/TRUE</li>
      </ul>

      <div class="callout">
        <strong>หมายเหตุสำคัญ:</strong> ข้อมูลอ้างอิงบทวิเคราะห์โบรกเกอร์ช่วง 17–22 ธ.ค. 2569 · SET ยังผันผวนและวอลุ่มเบาบาง · ควรดูปัจจัยเฉพาะตัว + จัดการความเสี่ยงเอง (ไม่ใช่คำแนะนำซื้อขายโดยตรง) · ตรวจสอบราคาเป้าหมายและข่าวล่าสุดก่อนตัดสินใจทุกครั้ง เพราะสถานการณ์เปลี่ยนเร็ว
      </div>
    </template>

  <script>
    const defaultConfig = {
      main_title: "วิเคราะห์ทองคำ (XAUUSD)",
      analysis_date: "ประจำวันพฤหัสบดีที่ 24 ธันวาคม 2569",
      overview_title: "ภาพรวมตลาดทองคำและปัจจัยมหภาค",
      overview_text: "ทองคำปรับตัวขึ้นเล็กน้อย เคลื่อนไหวใกล้ระดับ $3,630–$3,635 โดยราคาทองคำในประเทศเปิดตลาดปรับขึ้นอยู่ใกล้ระดับ 58,550 บาท ตลาดยังได้รับแรงกดดันจากความคาดหวังการขึ้นดอกเบี้ยของเฟดและราคาน้ำมันที่ยังอยู่ในระดับสูง ซึ่งเพิ่มความกังวลเรื่องเงินเฟ้อ อย่างไรก็ตาม มีแรงซื้อกลับเข้ามาในช่วงเช้าของวันนี้หลังจากราคาลงไปทดสอบแนวต่ำก่อนหน้า และตลาดยังจับตาข้อมูลเศรษฐกิจสหรัฐฯ และทิศทางดอกเบี้ยในระยะถัดไป",
      technical_title: "มุมมองทางเทคนิค",
      technical_text: "ราคาทองคำโลกอยู่ใกล้ $3,630–$3,635 แนวรับสำคัญอยู่ที่ $3,600–$3,590 หากหลุดอาจทดสอบ $3,580–$3,550 แนวรับถัดไปอยู่แถว $3,530–$3,500 แนวต้านสำคัญอยู่ที่ $3,650–$3,700 หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750 แนวโน้มระยะสั้นยังแกว่งตัวในกรอบ หลังจากปรับลงแรงก่อนหน้านี้ ราคาพยายามสร้างฐานแต่ยังไม่ทะลุแนวต้านสำคัญ",
      zones_title: "Zone สำคัญวันนี้ (ทองคำ XAUUSD)",
      support_title: "แนวรับ (BUY ZONE)",
      resistance_title: "แนวต้าน (SELL ZONE)",
      strategy_title: "กลยุทธ์การเทรดวันนี้",
      strategy_main: "🔄 กลยุทธ์หลัก: Buy on Dip ใกล้แนวรับ หรือ Sell on Strength ใกล้แนวต้าน",
      strategy_note: "Sideways ถึง mildly bullish ระยะสั้น (หลัง rebound) แต่ยังต้องระมัดระวังจนกว่าจะปิดเหนือ $3,650–$3,660 — ตั้ง Stop Loss แน่น ควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด และระวังความผันผวนจากสภาพคล่องบางช่วงคริสต์มาสอีฟ",
      summary_title: "สรุปแนวโน้มวันนี้",
      background_color: "#1a1a2e",
      accent_color: "#ffd700",
      text_color: "#ffffff",
      card_background: "rgba(255, 255, 255, 0.05)",
      font_family: "Sarabun",
      font_size: 16
    };

    const themes = ['dark', 'light', 'blue', 'green', 'purple'];
    let currentTheme = 'dark';
    let currentFont = 'Sarabun';

    // คืนค่า Date ที่มีปี/เดือน/วัน/วันในสัปดาห์ตรงกับเวลาประเทศไทย (UTC+7)
    function getThaiDate() {
      const now = new Date();
      const utc = now.getTime() + (now.getTimezoneOffset() * 60000);
      return new Date(utc + (3600000 * 7));
    }

    let currentDate = getThaiDate();

    // หมายเหตุ: key ใช้วันที่แบบไทย (ปี พ.ศ.) รูปแบบ YYYY-MM-DD เช่น '2569-12-23'
    const dateData = {
      '2569-12-21': {
        analysis_date: "ประจำวันจันทร์ที่ 21 ธันวาคม 2569",
        main_title: "วิเคราะห์ทองคำ (XAUUSD)",
        spotPrice: "$3,619 (ปิด 21 ธ.ค.)",
        overview_title: "ภาพรวมตลาดทองคำและปัจจัยมหภาค",
        overview_text: "สัปดาห์สุดท้ายของปี 2569 เปิดฉากด้วยความเสี่ยงภูมิรัฐศาสตร์ที่ยังคุกรุ่น ขณะที่ทองคำแกว่งตัวในกรอบ $3,570–$3,630 ก่อนปิดที่ประมาณ $3,619 หลังแตะระดับต่ำสุดในรอบกว่า 3 สัปดาห์ บริเวณ $3,580–$3,600 ตลาดยังถูกกดดันจาก DXY ที่แข็งค่าใกล้ 106+ และ Bond Yield สหรัฐฯ 10 ปี แถว 5.00–5.02% ส่วนตลาดหุ้นสหรัฐฯ ขึ้นต่อเนื่องเป็นวันที่ 4 นำโดยกลุ่ม megacaps",
        technical_title: "มุมมองทางเทคนิค",
        technical_text: "ทองคำยังเคลื่อนไหวต่ำกว่าค่าเฉลี่ยสำคัญหลายช่วงเวลา โครงสร้างระยะสั้นเป็นขาลงถึงออกข้างในกรอบ $3,570–$3,630 การดีดขึ้นยังถือเป็นการรีบาวด์ในกรอบจนกว่าจะปิดเหนือ $3,650 ได้อย่างชัดเจน",
        strategy_main: "📉 กลยุทธ์หลัก: Sell on Rally (ขายเมื่อดีดขึ้นทดสอบแนวต้าน)",
        strategy_note: "ภาพรวมระยะสั้นยังเอียงไปทางลบจากมุมมองเฟด hawkish และเงินเฟ้อที่ยังเหนียวแน่น ตั้ง Stop Loss แน่น ควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด และจับตาข้อมูล PCE วันพุธที่ 23 ธ.ค. อย่างใกล้ชิด",
        stats: [
          { icon: "🥇", label: "ทองคำปิด (21 ธ.ค.)", value: "$3,619" },
          { icon: "💵", label: "ดัชนีดอลลาร์ (DXY)", value: "106+ (ใกล้สูงสุดรอบหลายเดือน)" },
          { icon: "📈", label: "โอกาสขึ้นดอกเบี้ย ม.ค. 2027", value: "80–85%" }
        ],
        bullets: [
          "ราคาทองคำแกว่งในกรอบ $3,570–$3,630 ก่อนปิดที่ประมาณ $3,619 หลังแตะระดับต่ำสุดในรอบกว่า 3 สัปดาห์",
          "ตะวันออกกลาง: การโจมตีเรือบรรทุกสินค้าและเรือ LNG ในและใกล้ช่องแคบฮอร์มุซยังต่อเนื่อง หนุนราคาน้ำมันและความกังวลเงินเฟ้อ",
          "Bond Yield สหรัฐฯ 10 ปี อยู่แถว 5.00–5.02% และ DXY แข็งค่าใกล้ 106 กดดันทองคำผ่านต้นทุนการถือครองที่สูงขึ้น",
          "Fed Funds effective ราว 4.14% เจ้าหน้าที่เฟดยังส่งสัญญาณ hawkish จากเงินเฟ้อที่ยังเหนียวแน่น",
          "ตลาดหุ้นสหรัฐฯ ขึ้นต่อเนื่องเป็นวันที่ 4: S&P 500 +0.66% ปิด 7,349.16 นำโดย Alphabet, Meta, Apple, Microsoft, Broadcom"
        ],
        technicalBullets: [
          "แนวโน้มระยะสั้นยังอ่อนแอ ราคาเคลื่อนไหวต่ำกว่าเส้นค่าเฉลี่ยสำคัญ",
          "การดีดขึ้นยังถือเป็นการรีบาวด์ในกรอบจนกว่าจะปิดเหนือ $3,650 ได้ชัดเจน",
          "แรงขายยังมีอยู่บริเวณ $3,630–$3,650",
          "หากหลุด $3,570 จะเสี่ยงทดสอบแนวรับถัดไปที่ $3,540–$3,560 และ $3,500–$3,520"
        ],
        supportZones: [
          { price: "$3,570 – $3,590", desc: "แนวรับที่ 1 — แนวรับแรกของรอบ" },
          { price: "$3,540 – $3,560", desc: "แนวรับที่ 2 — หากหลุดแนวแรกจะมีโอกาสทดสอบโซนนี้" },
          { price: "$3,500 – $3,520", desc: "แนวรับที่ 3 — แนวรับสำคัญถัดไป" }
        ],
        resistanceZones: [
          { price: "$3,630 – $3,650", desc: "แนวต้านที่ 1 — โซนขายระยะสั้น จุดชี้วัดสำคัญของโครงสร้างขาลง" },
          { price: "$3,680 – $3,700", desc: "แนวต้านที่ 2 — หากผ่านได้จะเปิดทางทดสอบแนวถัดไป" },
          { price: "$3,730 – $3,750", desc: "แนวต้านที่ 3 — เป้าหมายถัดไปหากผ่านแนวต้านที่ 2" }
        ],
        tradePlan: [
          { label: "โซนขาย (Sell Zone):", value: "$3,630 – $3,650" },
          { label: "Take Profit (TP):", value: "$3,590 – $3,570" },
          { label: "Stop Loss (SL):", value: "ปิดเหนือ $3,650" },
          { label: "ความเสี่ยงต่อเทรด:", value: "≤ 1%" }
        ],
        summaryPoints: [
          { title: "🔻 ทิศทางระยะสั้น", text: "Bearish ถึง Sideways จนกว่าจะปิดเหนือ $3,650 ได้ชัดเจน" },
          { title: "🛢️ น้ำมัน", text: "WTI ปิดราว $81.8 รับความเสี่ยงช่องแคบฮอร์มุซ หนุนความกังวลเงินเฟ้อ" },
          { title: "🟠 Bitcoin", text: "แกว่งราว $44,900–45,000 ผันผวนสูงตาม risk sentiment" },
          { title: "🇺🇸 หุ้นสหรัฐฯ", text: "S&P 500 +0.66% ขึ้นวันที่ 4 ติดต่อกัน นำโดยกลุ่ม megacaps" }
        ]
      },
      '2569-12-22': {
        analysis_date: "ประจำวันอังคารที่ 22 ธันวาคม 2569",
        main_title: "วิเคราะห์ทองคำ (XAUUSD)",
        spotPrice: "$3,600 (ปิด 22 ธ.ค.)",
        overview_title: "ภาพรวมตลาดทองคำและปัจจัยมหภาค",
        overview_text: "ตลาดกลับสู่โหมดระมัดระวัง หุ้นกลุ่มชิปร่วงแรงหลังวุฒิสภาสหรัฐฯ ผ่านกฎหมายควบคุมการส่งออกชิป AI และ S&P Global ปรับลดเรตติ้ง Nvidia เป็น AA− ขณะที่ทองคำปิดราว $3,600 ใกล้ขอบล่างของกรอบ $3,570–$3,630 น้ำมัน WTI ปรับขึ้นไปใกล้ $84.3–84.5 จากความเสี่ยงในช่องแคบฮอร์มุซ และ Bitcoin ฟื้นตัวแรงขึ้นไปใกล้ $47,600–48,500",
        technical_title: "มุมมองทางเทคนิค",
        technical_text: "ทองคำปิดที่ประมาณ $3,600 ใกล้ขอบล่างของกรอบ $3,570–$3,630 และยังเคลื่อนไหวต่ำกว่าค่าเฉลี่ยสำคัญหลายช่วงเวลา โครงสร้างระยะสั้นยังเป็นขาลงถึงออกข้าง การดีดขึ้นยังเป็นการรีบาวด์ในกรอบจนกว่าจะปิดเหนือ $3,650 ได้อย่างชัดเจน",
        strategy_main: "📉 กลยุทธ์หลัก: Sell on Rally (ขายเมื่อดีดขึ้นทดสอบแนวต้าน)",
        strategy_note: "ความผันผวนสูงขึ้นจากแรงขายหุ้นกลุ่มชิปและความไม่แน่นอนก่อนข้อมูล PCE วันพุธที่ 23 ธ.ค. ควรรอจังหวะราคาดีดขึ้นทดสอบแนวต้าน ตั้ง Stop Loss แน่น และควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด",
        stats: [
          { icon: "🥇", label: "ทองคำปิด (22 ธ.ค.)", value: "$3,600" },
          { icon: "🛢️", label: "น้ำมันดิบ WTI (22 ธ.ค.)", value: "$84.3 – $84.5" },
          { icon: "🟠", label: "Bitcoin (22 ธ.ค.)", value: "$47,600 – $48,500" }
        ],
        bullets: [
          "S&P 500 -0.42% ปิดราว 7,318; Nasdaq -1.08% ปิด 24,746; Dow เกือบนิ่ง",
          "NVDA ร่วงประมาณ 4.6% และ AMD -5.8% หลังวุฒิสภาผ่านกฎหมายควบคุมการส่งออกชิป AI + S&P Global ปรับลดเรตติ้ง Nvidia เป็น AA−",
          "น้ำมันดิบ WTI ปรับขึ้นไปใกล้ $84.3–84.5 จากความเสี่ยงด้านอุปทานในช่องแคบฮอร์มุซ",
          "Bitcoin ฟื้นตัวแรงขึ้นไปใกล้ $47,600–48,500 หลังแกว่งที่ $44,900–45,000 เมื่อวันก่อน",
          "ทองคำยังถูกกดดันจากดอลลาร์แข็งและ Bond Yield สูง ตลาดรอข้อมูล PCE และ GDP วันพุธที่ 23 ธ.ค."
        ],
        technicalBullets: [
          "ราคาปิดที่ประมาณ $3,600 ใกล้ขอบล่างของกรอบ $3,570–$3,630",
          "ยังเคลื่อนไหวต่ำกว่าค่าเฉลี่ยสำคัญหลายช่วงเวลา แนวโน้มระยะสั้นยังอ่อนแอ",
          "แรงขายยังมีอยู่บริเวณ $3,630–$3,650 และการดีดขึ้นยังเป็นเพียงการรีบาวด์ในกรอบ",
          "หากหลุด $3,570 จะเสี่ยงทดสอบแนวรับถัดไปที่ $3,540–$3,560 และ $3,500–$3,520"
        ],
        supportZones: [
          { price: "$3,570 – $3,590", desc: "แนวรับที่ 1 — แนวรับแรกของรอบ" },
          { price: "$3,540 – $3,560", desc: "แนวรับที่ 2 — หากหลุดแนวแรกจะมีโอกาสทดสอบโซนนี้" },
          { price: "$3,500 – $3,520", desc: "แนวรับที่ 3 — แนวรับสำคัญถัดไป" }
        ],
        resistanceZones: [
          { price: "$3,630 – $3,650", desc: "แนวต้านที่ 1 — โซนขายระยะสั้น จุดชี้วัดสำคัญของโครงสร้างขาลง" },
          { price: "$3,680 – $3,700", desc: "แนวต้านที่ 2 — หากผ่านได้จะเปิดทางทดสอบแนวถัดไป" },
          { price: "$3,730 – $3,750", desc: "แนวต้านที่ 3 — เป้าหมายถัดไปหากผ่านแนวต้านที่ 2" }
        ],
        tradePlan: [
          { label: "โซนขาย (Sell Zone):", value: "$3,630 – $3,650" },
          { label: "Take Profit (TP):", value: "$3,590 – $3,570" },
          { label: "Stop Loss (SL):", value: "ปิดเหนือ $3,650" },
          { label: "ความเสี่ยงต่อเทรด:", value: "≤ 1%" }
        ],
        summaryPoints: [
          { title: "🔻 ทิศทางระยะสั้น", text: "Bearish ถึง Sideways จนกว่าจะปิดเหนือ $3,650 ได้ชัดเจน" },
          { title: "💻 หุ้นกลุ่มชิป", text: "NVDA ~-4.6%, AMD -5.8% กดดันบรรยากาศการลงทุนโดยรวม" },
          { title: "🛢️ น้ำมัน", text: "WTI ขึ้นไปใกล้ $84.3–84.5 จากความเสี่ยงช่องแคบฮอร์มุซ" },
          { title: "🟠 Bitcoin", text: "ฟื้นตัวขึ้นใกล้ $47,600–48,500 หลังปรับฐานแรงเมื่อวันก่อน" }
        ]
      },
      '2569-12-23': {
        analysis_date: "ประจำวันพุธที่ 23 ธันวาคม 2569",
        main_title: "วิเคราะห์ทองคำ (XAUUSD)",
        spotPrice: "$3,600 – $3,610",
        overview_title: "ภาพรวมตลาดทองคำและปัจจัยมหภาค",
        overview_text: "ทองคำเคลื่อนไหวใกล้ระดับ $3,600–$3,610 หลังปรับตัวลงต่อเนื่องในช่วง 2–3 วันที่ผ่านมา และแตะระดับต่ำสุดในรอบกว่า 3 สัปดาห์บริเวณ $3,580–$3,600 ขณะที่ราคาทองในประเทศล่าสุดอยู่ใกล้ระดับ 58,000 บาท ตลาดยังถูกกดดันจากราคาน้ำมันที่ปรับตัวสูงขึ้น ดอลลาร์แข็งค่า และ Bond Yield เหนือ 5% โดยวันนี้จับตาข้อมูลเงินเฟ้อ PCE และ GDP ของสหรัฐฯ",
        technical_title: "มุมมองทางเทคนิค",
        technical_text: "แนวโน้มระยะสั้นยังเป็นขาลง ราคาเคลื่อนไหวต่ำกว่าค่าเฉลี่ยสำคัญหลายช่วงเวลา และแรงขายยังมีอยู่ แนวรับสำคัญอยู่ที่ $3,590–$3,580 หากหลุดอาจทดสอบ $3,550–$3,530 และ $3,500–$3,480 แนวต้านสำคัญอยู่ที่ $3,650–$3,700 หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750",
        strategy_main: "📉 กลยุทธ์หลัก: Sell on Rally หรือรอ Breakdown ที่ยืนยันแล้ว",
        strategy_note: "ตั้ง Stop Loss แน่น ควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด ควรติดตามการเคลื่อนไหวของดอลลาร์ อัตราผลตอบแทนพันธบัตร ราคาน้ำมัน และข้อมูล PCE อย่างใกล้ชิด หากตัวเลขเงินเฟ้อออกมาสูงกว่าคาด อาจกดดันราคาทองคำลงต่อ",
        stats: [
          { icon: "🥇", label: "ทองคำโลก (XAUUSD)", value: "$3,600 – $3,610" },
          { icon: "🇹🇭", label: "ทองคำในประเทศ", value: "ใกล้ 58,000 บาท" },
          { icon: "📈", label: "โอกาสขึ้นดอกเบี้ย ม.ค. 2027", value: "80–85%" }
        ],
        bullets: [
          "ราคาทองคำเคลื่อนไหวใกล้ $3,600–$3,610 หลังปรับตัวลงต่อเนื่อง 2–3 วัน และแตะต่ำสุดรอบกว่า 3 สัปดาห์บริเวณ $3,580–$3,600",
          "ราคาน้ำมันที่ปรับตัวสูงขึ้นเพิ่มความกังวลเรื่องเงินเฟ้อ เสริมมุมมองว่าเฟดอาจต้องขึ้นดอกเบี้ยเพิ่มเติม",
          "ความคาดหวังการขึ้นดอกเบี้ยเดือนมกราคม 2027 ยังอยู่ในระดับสูงราว 80–85%",
          "ดอลลาร์แข็งค่า (DXY ราว 106+) และอัตราผลตอบแทนพันธบัตรสหรัฐฯ 10 ปีเหนือ 5% ทำให้ต้นทุนการถือครองทองคำเพิ่มขึ้น",
          "ตลาดรอข้อมูลเงินเฟ้อ PCE ของสหรัฐฯ ซึ่งเป็นดัชนีที่เฟดให้ความสำคัญ หากออกมาสูงกว่าคาดอาจกดดันราคาทองคำลงต่อ",
          "มุมมองปี 2569: ทองคำยังอยู่ในโหมดปรับฐานแรง และอาจเป็นปีที่ปรับตัวลงหนักที่สุดนับตั้งแต่ปี 2013"
        ],
        technicalBullets: [
          "ราคาทองคำโลกอยู่ใกล้ระดับ $3,600–$3,610 หลังแตะต่ำสุดรอบกว่า 3 สัปดาห์ที่ $3,580–$3,600",
          "แนวรับสำคัญ: $3,590–$3,580 → หากหลุดตามด้วย $3,550–$3,530 และ $3,500–$3,480",
          "แนวต้านสำคัญ: $3,650–$3,700 → หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750",
          "ระยะสั้นยังเป็นขาลง และต้องปิดเหนือ $3,650 ได้อย่างชัดเจนก่อนจึงจะมองเป็นบวก",
          "แรงขายยังมีอยู่ ราคาเคลื่อนไหวต่ำกว่าค่าเฉลี่ยสำคัญหลายช่วงเวลา"
        ],
        supportZones: [
          { price: "$3,570 – $3,590", desc: "แนวรับที่ 1 — แนวรับแรกของรอบ (โซน $3,590–$3,580 เป็นแนวรับสำคัญที่ต้องรักษาไว้ให้ได้)" },
          { price: "$3,540 – $3,560", desc: "แนวรับที่ 2 — หากหลุด $3,570–$3,580 จะเสี่ยงทดสอบโซนนี้ก่อน" },
          { price: "$3,500 – $3,520", desc: "แนวรับที่ 3 — แนวรับสำคัญถัดไป ($3,500–$3,480) หากแรงขายยังต่อเนื่อง" }
        ],
        resistanceZones: [
          { price: "$3,630 – $3,650", desc: "แนวต้านที่ 1 — แนวต้านแรกของรอบ ต้องปิดเหนือ $3,650 ได้ชัดเจนเพื่อกลับเป็นบวก" },
          { price: "$3,680 – $3,700", desc: "แนวต้านที่ 2 — หากผ่านได้มีโอกาสกลับไปทดสอบแนวถัดไป ($3,650–$3,700)" },
          { price: "$3,730 – $3,750", desc: "แนวต้านที่ 3 — เป้าหมายถัดไประยะสั้น หากผ่าน $3,700 ได้ ($3,700–$3,750)" }
        ],
        tradePlan: [
          { label: "โซนขาย (Sell Zone):", value: "$3,630 – $3,650" },
          { label: "Take Profit (TP):", value: "$3,590 – $3,570" },
          { label: "Stop Loss (SL):", value: "ปิดเหนือ $3,650" },
          { label: "ความเสี่ยงต่อเทรด:", value: "≤ 1%" }
        ],
        summaryPoints: [
          { title: "🔻 ทิศทางระยะสั้น", text: "Bearish ถึง Sideways จนกว่าจะปิดเหนือ $3,650 ได้ชัดเจน" },
          { title: "⛽ ปัจจัยกดดัน", text: "น้ำมันแพงหนุนความกังวลเงินเฟ้อ + ดอลลาร์แข็ง + Bond Yield เหนือ 5% + คาดเฟดขึ้นดอกเบี้ย ม.ค. 2027" },
          { title: "📊 แนวรับ–แนวต้าน", text: "รับ: $3,570–$3,590 / $3,540–$3,560 / $3,500–$3,520 | ต้าน: $3,630–$3,650 / $3,680–$3,700 / $3,730–$3,750" },
          { title: "🎯 กลยุทธ์", text: "Sell on rally ใกล้แนวต้าน หรือรอ Breakdown ที่ยืนยัน ตั้ง SL แน่น Risk ≤ 1% ต่อเทรด" }
        ]
      },
      '2569-12-24': {
        analysis_date: "ประจำวันพฤหัสบดีที่ 24 ธันวาคม 2569",
        main_title: "วิเคราะห์ทองคำ (XAUUSD)",
        spotPrice: "$3,630 – $3,635",
        overview_title: "ภาพรวมตลาดทองคำและปัจจัยมหภาค",
        overview_text: "ทองคำปรับตัวขึ้นเล็กน้อย เคลื่อนไหวใกล้ระดับ $3,630–$3,635 โดยราคาทองคำในประเทศเปิดตลาดปรับขึ้นอยู่ใกล้ระดับ 58,550 บาท ตลาดยังได้รับแรงกดดันจากความคาดหวังการขึ้นดอกเบี้ยของเฟดและราคาน้ำมันที่ยังอยู่ในระดับสูง ซึ่งเพิ่มความกังวลเรื่องเงินเฟ้อ อย่างไรก็ตาม มีแรงซื้อกลับเข้ามาในช่วงเช้าของวันนี้หลังจากราคาลงไปทดสอบแนวต่ำก่อนหน้า และตลาดยังจับตาข้อมูลเศรษฐกิจสหรัฐฯ และทิศทางดอกเบี้ยในระยะถัดไป",
        technical_title: "มุมมองทางเทคนิค",
        technical_text: "ราคาทองคำโลกอยู่ใกล้ $3,630–$3,635 แนวรับสำคัญอยู่ที่ $3,600–$3,590 หากหลุดอาจทดสอบ $3,580–$3,550 แนวรับถัดไปอยู่แถว $3,530–$3,500 แนวต้านสำคัญอยู่ที่ $3,650–$3,700 หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750 แนวโน้มระยะสั้นยังแกว่งตัวในกรอบ หลังจากปรับลงแรงก่อนหน้านี้ ราคาพยายามสร้างฐานแต่ยังไม่ทะลุแนวต้านสำคัญ",
        strategy_main: "🔄 กลยุทธ์หลัก: Buy on Dip ใกล้แนวรับ หรือ Sell on Strength ใกล้แนวต้าน",
        strategy_note: "Sideways ถึง mildly bullish ระยะสั้น (หลัง rebound) แต่ยังต้องระมัดระวังจนกว่าจะปิดเหนือ $3,650–$3,660 — ตั้ง Stop Loss แน่น ควบคุมความเสี่ยงไม่เกิน 1% ต่อการเทรด และระวังความผันผวนจากสภาพคล่องบางช่วงคริสต์มาสอีฟ",
        stats: [
          { icon: "🥇", label: "ทองคำโลก (XAUUSD)", value: "$3,630 – $3,635" },
          { icon: "🇹🇭", label: "ทองคำในประเทศ (เปิดตลาด)", value: "ใกล้ 58,550 บาท" },
          { icon: "📈", label: "โอกาสขึ้นดอกเบี้ย ม.ค. 2027", value: "85%+" }
        ],
        bullets: [
          "ราคาทองคำฟื้นตัวเล็กน้อยหลังปรับลงในช่วงก่อนหน้า เคลื่อนไหวใกล้ระดับ $3,630–$3,635 (เซสชันสูงใกล้ $3,635–$3,638)",
          "ราคาทองคำในประเทศเปิดตลาดปรับขึ้นอยู่ใกล้ระดับ 58,550 บาท",
          "ตลาดยังถูกกดดันจากความคาดหวังการขึ้นดอกเบี้ยของเฟด (โอกาสขึ้น 25 bps เดือน ม.ค. 2027 ราว 85%+) หลัง Core PCE ยังสูงกว่าเป้า",
          "ราคาน้ำมันที่ยังอยู่ในระดับสูงเพิ่มความกังวลเรื่องเงินเฟ้อ แม้ล่าสุดจะปรับฐานลงหลังทรัมป์ส่งสัญญาณไม่มีแผนโจมตีอิหร่านในทันที",
          "แรงซื้อกลับเข้ามาในช่วงเช้าของวันนี้ หลังจากราคาลงไปทดสอบแนวต่ำก่อนหน้า",
          "DXY แข็งค่าใกล้ 106.20 และ Bond Yield สหรัฐฯ 10 ปีราว 5.02% ยังเป็นแรงกดดันหลัก — วันนี้เป็นคริสต์มาสอีฟ สภาพคล่องบาง"
        ],
        technicalBullets: [
          "ราคาทองคำโลกอยู่ใกล้ระดับ $3,630–$3,635 ฟื้นตัวเล็กน้อยจากโซนต่ำช่วงก่อนหน้า (เซสชันสูงใกล้ $3,635–$3,638)",
          "แนวรับสำคัญ: $3,600–$3,590 → หากหลุดอาจทดสอบ $3,580–$3,550 → แนวรับถัดไปอยู่แถว $3,530–$3,500",
          "แนวต้านสำคัญ: $3,650–$3,700 → หากผ่านได้มีโอกาสกลับไปทดสอบ $3,700–$3,750",
          "แนวโน้มระยะสั้นยังแกว่งตัวในกรอบ หลังปรับลงแรงก่อนหน้า ราคาพยายามสร้างฐานแต่ยังไม่ทะลุแนวต้านสำคัญ",
          "ต้องปิดเหนือ $3,650–$3,660 ได้ชัดเจนก่อนจึงจะมองเป็นบวกมากขึ้น ท่ามกลางสภาพคล่องบางช่วงคริสต์มาสอีฟ"
        ],
        supportZones: [
          { price: "$3,600 – $3,610", desc: "แนวรับที่ 1 — แนวรับแรกของรอบ (โซน $3,600–$3,590 เป็นแนวรับสำคัญตามรายงานวิเคราะห์)" },
          { price: "$3,570 – $3,580", desc: "แนวรับที่ 2 — หากหลุดแนวแรกจะเสี่ยงทดสอบโซนนี้ ($3,580–$3,550)" },
          { price: "$3,540 – $3,550", desc: "แนวรับที่ 3 — แนวรับถัดไป ($3,530–$3,500) หากแรงขายยังต่อเนื่อง" }
        ],
        resistanceZones: [
          { price: "$3,650 – $3,660", desc: "แนวต้านที่ 1 — ต้องปิดเหนือโซนนี้ได้ชัดเจนเพื่อยืนยันการฟื้นตัว" },
          { price: "$3,680 – $3,700", desc: "แนวต้านที่ 2 — หากผ่านได้มีโอกาสกลับไปทดสอบแนว $3,700–$3,750" },
          { price: "$3,730 – $3,750", desc: "แนวต้านที่ 3 — เป้าหมายถัดไประยะสั้น หากผ่านแนวต้านที่ 2 ได้" }
        ],
        tradePlan: [
          { label: "โซน Buy on Dip:", value: "$3,600 – $3,610" },
          { label: "โซน Sell on Strength:", value: "$3,650 – $3,660" },
          { label: "Take Profit (TP):", value: "$3,650 – $3,660 / $3,680 – $3,700" },
          { label: "Stop Loss (SL):", value: "หลุด $3,590 (ฝั่ง Buy)" },
          { label: "ความเสี่ยงต่อเทรด:", value: "≤ 1%" }
        ],
        summaryPoints: [
          { title: "🔄 ทิศทางระยะสั้น", text: "Sideways ถึง mildly bullish (หลัง rebound) แต่ยังระมัดระวังจนกว่าจะปิดเหนือ $3,650–$3,660" },
          { title: "⛽ ปัจจัยกดดัน", text: "Fed คาดขึ้นดอกเบี้ย ม.ค. 2027 ราว 85%+ · DXY 106.20 · US 10Y ~5.02% · ราคาน้ำมันยังสูง" },
          { title: "📊 แนวรับ–แนวต้าน", text: "รับ: $3,600–$3,610 / $3,570–$3,580 / $3,540–$3,550 | ต้าน: $3,650–$3,660 / $3,680–$3,700 / $3,730–$3,750" },
          { title: "🧭 กลยุทธ์", text: "Buy on dip ใกล้ support หรือ Sell on strength ใกล้ต้าน ตั้ง SL แน่น Risk ≤ 1% ต่อเทรด" }
        ]
      }
    };

    const availableDateKeys = Object.keys(dateData).sort();

    // key เป็นปี พ.ศ. (YYYY-MM-DD) เช่น '2569-12-23'
    function getDateKey(date = currentDate) {
      const year = date.getFullYear() + 543;
      const month = String(date.getMonth() + 1).padStart(2, '0');
      const day = String(date.getDate()).padStart(2, '0');
      return `${year}-${month}-${day}`;
    }

    function setDateFromKey(key) {
      const parts = key.split('-').map(Number);
      currentDate = new Date(parts[0] - 543, parts[1] - 1, parts[2]);
    }

    // เลือกวันที่จะแสดงตอนเปิดหน้า: วันนี้ (ถ้ามีข้อมูล) → วันล่าสุดที่ไม่เกินวันนี้ → วันแรกที่มีข้อมูล
    function pickInitialDate() {
      const todayKey = getDateKey(getThaiDate());
      if (dateData[todayKey]) return todayKey;
      const pastKeys = availableDateKeys.filter(key => key <= todayKey);
      if (pastKeys.length) return pastKeys[pastKeys.length - 1];
      return availableDateKeys[0];
    }

    function goToOffset(step) {
      const idx = availableDateKeys.indexOf(getDateKey());
      const nextIdx = idx + step;
      if (nextIdx < 0 || nextIdx >= availableDateKeys.length) return;
      setDateFromKey(availableDateKeys[nextIdx]);
      updateDateDisplay();
      loadDateData();
      updateNavigationButtons();
      showToast(step < 0 ? 'ย้อนกลับไปวันก่อนหน้า! ◀' : 'ไปยังวันถัดไป! ▶');

      // ข้อมูลรายวันเป็นของทองคำ — ถ้ากำลังดูสินทรัพย์อื่นอยู่ ให้สลับกลับมาหน้าทองคำ
      const goldPage = document.getElementById('asset-gold');
      if (goldPage && goldPage.classList.contains('is-hidden')) {
        openCategory('asset-gold');
      }
    }

    function previousDay() {
      goToOffset(-1);
    }

    function nextDay() {
      goToOffset(1);
    }

    function updateNavigationButtons() {
      const navButtons = document.querySelectorAll('.nav-btn');
      const prevBtn = navButtons[0];
      const nextBtn = navButtons[1];
      const idx = availableDateKeys.indexOf(getDateKey());
      const hasPrev = idx > 0;
      const hasNext = idx >= 0 && idx < availableDateKeys.length - 1;

      if (prevBtn) prevBtn.style.display = hasPrev ? 'inline-flex' : 'none';
      if (nextBtn) nextBtn.style.display = hasNext ? 'inline-flex' : 'none';

      const navWrap = document.querySelector('.navigation-buttons');
      if (navWrap) navWrap.style.display = (hasPrev || hasNext) ? 'flex' : 'none';
    }

    function updateDateDisplay() {
      const months = [
        'มกราคม', 'กุมภาพันธ์', 'มีนาคม', 'เมษายน', 'พฤษภาคม', 'มิถุนายน',
        'กรกฎาคม', 'สิงหาคม', 'กันยายน', 'ตุลาคม', 'พฤศจิกายน', 'ธันวาคม'
      ];
      const dayNames = [
        'วันอาทิตย์', 'วันจันทร์', 'วันอังคาร', 'วันพุธ', 'วันพฤหัสบดี', 'วันศุกร์', 'วันเสาร์'
      ];

      const dayOfWeek = currentDate.getDay();
      const day = currentDate.getDate();
      const month = months[currentDate.getMonth()];
      const year = currentDate.getFullYear() + 543;

      const dateString = `ประจำ${dayNames[dayOfWeek]}ที่ ${day} ${month} ${year}`;
      document.getElementById('analysis-date').textContent = dateString;

      if (window.elementSdk && window.elementSdk.config) {
        window.elementSdk.setConfig({ analysis_date: dateString });
      }
    }

    function renderZones(cardId, zones) {
      const card = document.getElementById(cardId);
      if (!card || !zones) return;
      card.querySelectorAll('.zone-level').forEach(el => el.remove());
      const html = zones.map(zone => `
        <div class="zone-level">
          <div class="zone-price">${zone.price}</div>
          <div class="zone-description">${zone.desc}</div>
        </div>
      `).join('');
      card.insertAdjacentHTML('beforeend', html);
    }

    // ---------- Weekly section snapshots (per date) ----------
    const weeklySectionIds = ['world-section', 'asset-silver', 'asset-bitcoin', 'asset-oil', 'us-stocks-section', 'thai-stocks-section'];
    const weeklySnapshotDates = ['2569-12-23', '2569-12-24']; // เรียงจากเก่าไปใหม่

    function applyWeeklySnapshot(dateKey) {
      // เลือก snapshot ล่าสุดที่ไม่เกินวันที่กำลังดู (เช่น วันที่ 21–22 ธ.ค. ใช้ชุดรายงานสัปดาห์ของ 23 ธ.ค.)
      let snapshotKey = weeklySnapshotDates[0];
      weeklySnapshotDates.forEach(key => {
        if (key <= dateKey) snapshotKey = key;
      });

      weeklySectionIds.forEach(id => {
        const section = document.getElementById(id);
        const tpl = document.getElementById(`tpl-${id}-${snapshotKey}`);
        if (section && tpl) {
          section.innerHTML = tpl.innerHTML;
        }
      });
    }

    function loadDateData() {
      const dateKey = getDateKey();
      const data = dateData[dateKey];

      if (!data) {
        showToast('ยังไม่มีข้อมูลสำหรับวันที่นี้ 📅');
        return;
      }

      document.getElementById('analysis-date').textContent = data.analysis_date;
      document.getElementById('main-title').textContent = data.main_title;
      document.getElementById('overview-title').textContent = data.overview_title;
      document.getElementById('overview-text').textContent = data.overview_text;
      document.getElementById('technical-title').textContent = data.technical_title;
      document.getElementById('technical-text').textContent = data.technical_text;
      document.getElementById('strategy-main').textContent = data.strategy_main;
      document.getElementById('strategy-note').textContent = data.strategy_note;

      const goldSpotPrice = document.getElementById('gold-spot-price');
      if (goldSpotPrice && data.spotPrice) {
        goldSpotPrice.textContent = data.spotPrice;
      }

      const statsGrid = document.getElementById('stats-grid');
      if (statsGrid && data.stats) {
        statsGrid.innerHTML = data.stats.map(stat => `
          <div class="stat-card">
            <div class="stat-icon">${stat.icon}</div>
            <div class="stat-label">${stat.label}</div>
            <div class="stat-value">${stat.value}</div>
          </div>
        `).join('');
      }

      const overviewBullets = document.getElementById('overview-bullets');
      if (overviewBullets && data.bullets) {
        overviewBullets.innerHTML = data.bullets.map(bullet => `<li>${bullet}</li>`).join('');
      }

      const technicalBullets = document.getElementById('technical-bullets');
      if (technicalBullets && data.technicalBullets) {
        technicalBullets.innerHTML = data.technicalBullets.map(bullet => `<li>${bullet}</li>`).join('');
      }

      renderZones('support-card', data.supportZones);
      renderZones('resistance-card', data.resistanceZones);

      const tradePlan = document.getElementById('trade-plan');
      if (tradePlan && data.tradePlan) {
        tradePlan.innerHTML = data.tradePlan.map(row => `
          <div class="trade-detail">
            <span class="trade-label">${row.label}</span>
            <span class="trade-value">${row.value}</span>
          </div>
        `).join('');
      }

      const summaryGrid = document.getElementById('summary-grid');
      if (summaryGrid && data.summaryPoints) {
        summaryGrid.innerHTML = data.summaryPoints.map(point => `
          <div class="summary-item">
            <strong>${point.title}</strong>
            <p>${point.text}</p>
          </div>
        `).join('');
      }

      applyWeeklySnapshot(dateKey);

      if (window.elementSdk && window.elementSdk.config) {
        window.elementSdk.setConfig({
          analysis_date: data.analysis_date,
          main_title: data.main_title,
          overview_title: data.overview_title,
          overview_text: data.overview_text,
          technical_title: data.technical_title,
          technical_text: data.technical_text,
          strategy_main: data.strategy_main,
          strategy_note: data.strategy_note
        });
      }
    }

    async function onConfigChange(config) {
      const customFont = config.font_family || defaultConfig.font_family;
      const baseFontStack = "'Sarabun', 'Noto Sans Thai', sans-serif";
      const baseSize = config.font_size || defaultConfig.font_size;

      document.body.style.fontFamily = `'${customFont}', ${baseFontStack}`;
      document.body.style.fontSize = `${baseSize}px`;

      document.getElementById('main-title').textContent = config.main_title || defaultConfig.main_title;
      document.getElementById('analysis-date').textContent = config.analysis_date || defaultConfig.analysis_date;
      document.getElementById('overview-title').textContent = config.overview_title || defaultConfig.overview_title;
      document.getElementById('overview-text').textContent = config.overview_text || defaultConfig.overview_text;
      document.getElementById('technical-title').textContent = config.technical_title || defaultConfig.technical_title;
      document.getElementById('technical-text').textContent = config.technical_text || defaultConfig.technical_text;
      document.getElementById('zones-title').textContent = config.zones_title || defaultConfig.zones_title;
      document.getElementById('support-title').textContent = config.support_title || defaultConfig.support_title;
      document.getElementById('resistance-title').textContent = config.resistance_title || defaultConfig.resistance_title;
      document.getElementById('strategy-title').textContent = config.strategy_title || defaultConfig.strategy_title;
      document.getElementById('strategy-main').textContent = config.strategy_main || defaultConfig.strategy_main;
      document.getElementById('strategy-note').textContent = config.strategy_note || defaultConfig.strategy_note;
      document.getElementById('summary-title').textContent = config.summary_title || defaultConfig.summary_title;

      const h1Elements = document.querySelectorAll('h1');
      h1Elements.forEach(el => {
        el.style.fontSize = `${baseSize * 2.2}px`;
      });

      const h2Elements = document.querySelectorAll('h2, .section-title');
      h2Elements.forEach(el => {
        el.style.fontSize = `${baseSize * 1.6}px`;
      });
    }

    function changeTheme(theme) {
      if (!themes.includes(theme)) return;
      currentTheme = theme;
      themes.forEach(t => document.body.classList.remove(`theme-${t}`));
      document.body.classList.add(`theme-${theme}`);

      document.querySelectorAll('#themeDropdown .dropdown-item').forEach(item => {
        item.classList.toggle('active', item.dataset.theme === theme);
      });

      showToast(`เปลี่ยนธีมเป็น ${getThemeName(theme)} แล้ว! 🎨`);
      closeAllDropdowns();
    }

    function getThemeName(theme) {
      const names = {
        'dark': 'โหมดมืด',
        'light': 'โหมดสว่าง',
        'blue': 'สีน้ำเงิน',
        'green': 'สีเขียว',
        'purple': 'สีม่วง'
      };
      return names[theme] || theme;
    }

    function changeFont(font) {
      currentFont = font;
      document.body.style.fontFamily = `'${font}', 'Noto Sans Thai', 'Sarabun', sans-serif`;

      if (window.elementSdk && window.elementSdk.config) {
        window.elementSdk.setConfig({ font_family: font });
      }

      document.querySelectorAll('#fontDropdown .dropdown-item').forEach(item => {
        item.classList.toggle('active', item.dataset.font === font);
      });

      showToast(`เปลี่ยนฟอนต์เป็น ${font} แล้ว! 🔤`);
      closeAllDropdowns();
    }

    function toggleDropdown(id) {
      const dropdown = document.getElementById(id);
      if (!dropdown) return;
      const isShown = dropdown.classList.contains('show');

      closeAllDropdowns();

      if (!isShown) {
        dropdown.classList.add('show');
      }
    }

    function closeAllDropdowns() {
      document.querySelectorAll('.dropdown-content').forEach(dropdown => {
        dropdown.classList.remove('show');
      });
    }

    function setActiveCategory(id) {
      document.querySelectorAll('.category-link').forEach(link => {
        link.classList.toggle('active', link.dataset.target === id);
      });
    }

    // เปิดหมวดที่เลือกเหมือนขึ้นหน้าใหม่: แสดงเฉพาะหมวดนั้นและเริ่มที่ด้านบนสุดของหน้า
    function openCategory(id, options = {}) {
      const links = Array.from(document.querySelectorAll('.category-link'));
      const link = links.find(item => item.dataset.target === id);
      const target = document.getElementById(id);
      if (!link || !target || !target.classList.contains('page-view')) return;

      document.querySelectorAll('.page-view').forEach(view => {
        view.classList.toggle('is-hidden', view.id !== id);
      });

      setActiveCategory(id);

      if (options.updateHash !== false && window.history && history.replaceState) {
        history.replaceState(null, '', '#' + (link.dataset.hash || id));
      }

      if (options.scrollToTop !== false) {
        window.scrollTo(0, 0);
      }
    }

    window.addEventListener('hashchange', () => {
      const hash = (location.hash || '').replace('#', '');
      const link = Array.from(document.querySelectorAll('.category-link'))
        .find(item => item.dataset.hash === hash || item.dataset.target === hash);
      if (link) openCategory(link.dataset.target, { updateHash: false });
    });

    document.addEventListener('click', (e) => {
      if (!e.target.closest('.control-btn')) {
        closeAllDropdowns();
      }
    });

    async function shareContent() {
      const title = document.getElementById('main-title').textContent;
      const text = `${title}\n\n${document.getElementById('overview-text').textContent.substring(0, 100)}...`;

      if (navigator.share) {
        try {
          await navigator.share({
            title: title,
            text: text
          });
          showToast('แชร์สำเร็จ! 📤');
        } catch (err) {
          if (err.name !== 'AbortError') {
            fallbackShare(text);
          }
        }
      } else {
        fallbackShare(text);
      }
    }

    function fallbackShare(text) {
      const textarea = document.createElement('textarea');
      textarea.value = text;
      textarea.style.position = 'fixed';
      textarea.style.opacity = '0';
      document.body.appendChild(textarea);
      textarea.select();

      try {
        document.execCommand('copy');
        showToast('คัดลอกข้อความแล้ว! 📋');
      } catch (err) {
        showToast('ไม่สามารถแชร์ได้ ❌');
      }

      document.body.removeChild(textarea);
    }

    function printContent() {
      showToast('เปิดหน้าต่างพิมพ์แล้ว! 🖨️');

      setTimeout(() => {
        window.print();
      }, 500);
    }

    async function exportPDF() {
      if (typeof html2canvas === 'undefined' || typeof window.jspdf === 'undefined') {
        showToast('ไลบรารีสำหรับส่งออก PDF ยังโหลดไม่เสร็จ กรุณารอสักครู่ ⏳');
        return;
      }

      showToast('กำลังสร้าง PDF... ⏳');

      const element = document.getElementById('content');
      const controlPanel = document.querySelector('.control-panel');
      const originalDisplay = controlPanel.style.display;
      controlPanel.style.display = 'none';

      try {
        const canvas = await html2canvas(element, {
          scale: 2,
          useCORS: true,
          logging: false,
          backgroundColor: currentTheme === 'light' ? '#f5f5f5' : '#1a1a2e'
        });

        const imgData = canvas.toDataURL('image/png');
        const { jsPDF } = window.jspdf;
        const pdf = new jsPDF({
          orientation: 'portrait',
          unit: 'mm',
          format: 'a4'
        });

        const imgWidth = 210;
        const pageHeight = 297;
        const imgHeight = (canvas.height * imgWidth) / canvas.width;
        let heightLeft = imgHeight;
        let position = 0;

        pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
        heightLeft -= pageHeight;

        while (heightLeft > 0) {
          position = heightLeft - imgHeight;
          pdf.addPage();
          pdf.addImage(imgData, 'PNG', 0, position, imgWidth, imgHeight);
          heightLeft -= pageHeight;
        }

        pdf.save(`gold-analysis-${getDateKey()}.pdf`);
        showToast('ส่งออก PDF สำเร็จ! 📄');
      } catch (err) {
        console.error('PDF Export Error:', err);
        showToast('ไม่สามารถส่งออก PDF ได้ ❌');
      } finally {
        controlPanel.style.display = originalDisplay;
      }
    }

    let toastTimeout = null;

    function showToast(message) {
      const toast = document.getElementById('toast');
      toast.textContent = message;
      toast.classList.add('show');

      clearTimeout(toastTimeout);
      toastTimeout = setTimeout(() => {
        toast.classList.remove('show');
      }, 3000);
    }

    // ---------- Initial render ----------
    (function init() {
      if ('scrollRestoration' in history) {
        history.scrollRestoration = 'manual';
      }

      const initialKey = pickInitialDate();
      if (initialKey) setDateFromKey(initialKey);
      updateDateDisplay();
      loadDateData();
      updateNavigationButtons();

      // เปิดหน้าตาม hash ถ้ามี เช่น #silver / #bitcoin / #oil — ไม่งั้นเริ่มที่หน้าทองคำ
      const hash = (location.hash || '').replace('#', '');
      const links = Array.from(document.querySelectorAll('.category-link'));
      const hashMatch = links.find(link => link.dataset.hash === hash || link.dataset.target === hash);
      const initialCategory = hashMatch ? hashMatch.dataset.target : (links[0] ? links[0].dataset.target : 'asset-gold');
      openCategory(initialCategory, { updateHash: false, scrollToTop: false });

      // เปิดหน้าใหม่ทุกครั้งให้เริ่มที่ด้านบนเสมอ (ไม่คืนตำแหน่งเลื่อนเดิม)
      window.scrollTo(0, 0);
    })();

    if (window.elementSdk) {
      window.elementSdk.init({
        defaultConfig,
        onConfigChange,
        mapToCapabilities: (config) => ({
          recolorables: [
            {
              get: () => config.background_color || defaultConfig.background_color,
              set: (value) => {
                config.background_color = value;
                window.elementSdk.setConfig({ background_color: value });
              }
            },
            {
              get: () => config.card_background || defaultConfig.card_background,
              set: (value) => {
                config.card_background = value;
                window.elementSdk.setConfig({ card_background: value });
              }
            },
            {
              get: () => config.text_color || defaultConfig.text_color,
              set: (value) => {
                config.text_color = value;
                window.elementSdk.setConfig({ text_color: value });
              }
            },
            {
              get: () => config.accent_color || defaultConfig.accent_color,
              set: (value) => {
                config.accent_color = value;
                window.elementSdk.setConfig({ accent_color: value });
              }
            }
          ],
          borderables: [],
          fontEditable: {
            get: () => config.font_family || defaultConfig.font_family,
            set: (value) => {
              config.font_family = value;
              window.elementSdk.setConfig({ font_family: value });
            }
          },
          fontSizeable: {
            get: () => config.font_size || defaultConfig.font_size,
            set: (value) => {
              config.font_size = value;
              window.elementSdk.setConfig({ font_size: value });
            }
          }
        }),
        mapToEditPanelValues: (config) => new Map([
          ["main_title", config.main_title || defaultConfig.main_title],
          ["analysis_date", config.analysis_date || defaultConfig.analysis_date],
          ["overview_title", config.overview_title || defaultConfig.overview_title],
          ["overview_text", config.overview_text || defaultConfig.overview_text],
          ["technical_title", config.technical_title || defaultConfig.technical_title],
          ["technical_text", config.technical_text || defaultConfig.technical_text],
          ["zones_title", config.zones_title || defaultConfig.zones_title],
          ["support_title", config.support_title || defaultConfig.support_title],
          ["resistance_title", config.resistance_title || defaultConfig.resistance_title],
          ["strategy_title", config.strategy_title || defaultConfig.strategy_title],
          ["strategy_main", config.strategy_main || defaultConfig.strategy_main],
          ["strategy_note", config.strategy_note || defaultConfig.strategy_note],
          ["summary_title", config.summary_title || defaultConfig.summary_title]
        ])
      });
    }
  </script>
</body>
</html>
