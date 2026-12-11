import { nextTick } from "vue";
import jsPDF from "jspdf";
import { Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell, WidthType, AlignmentType, convertInchesToTwip, BorderStyle } from "docx";

function captureChartImage(chartInstance: any): string | null {
  if (!chartInstance) return null;
  try {
    const chart = chartInstance.chart;
    if (chart && typeof chart.toBase64Image === 'function') {
      return chart.toBase64Image();
    }
    if (typeof chartInstance.toBase64Image === 'function') {
      return chartInstance.toBase64Image();
    }
  } catch {
    // silent
  }
  return null;
}

function getReportTimestamp(): string {
  return new Date().toLocaleString("en-US", {
    year: "numeric", month: "long", day: "numeric",
    hour: "2-digit", minute: "2-digit",
  });
}

function getReportDate(): string {
  return new Date().toLocaleString("en-US", {
    year: "numeric", month: "long", day: "numeric",
  });
}

function downloadBlob(blob: Blob, filename: string): void {
  const url = URL.createObjectURL(blob);
  const a = document.createElement("a");
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  setTimeout(() => URL.revokeObjectURL(url), 1000);
}

// ─── PDF Report (keep as-is, already styled well) ──────────────────────────

function generatePdfReport(
  lineImage: string | null,
  barImage: string | null,
  partnerData: Record<string, any>[],
  kpiSummary: Record<string, any>[],
  industryData: Record<string, any>[],
  filename: string,
): void {
  const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: "a4" });
  const pageW = doc.internal.pageSize.getWidth();
  const margin = 18;
  const usable = pageW - margin * 2;

  doc.setFont("helvetica", "bold");
  doc.setFontSize(20);
  doc.setTextColor(30, 41, 59);
  doc.text("Analytics Report", margin, 22);

  doc.setFont("helvetica", "normal");
  doc.setFontSize(9);
  doc.setTextColor(100, 116, 139);
  doc.text(`Generated: ${getReportTimestamp()}`, margin, 30);

  doc.setDrawColor(99, 102, 241);
  doc.setLineWidth(0.6);
  doc.line(margin, 33, pageW - margin, 33);

  let y = 42;

  doc.setFont("helvetica", "bold");
  doc.setFontSize(12);
  doc.setTextColor(30, 41, 59);
  doc.text("Key Performance Indicators", margin, y);
  y += 7;

  kpiSummary.forEach((kpi) => {
    doc.setFont("helvetica", "normal");
    doc.setFontSize(9);
    doc.setTextColor(51, 65, 85);
    doc.text(`${kpi.Metric}: `, margin + 2, y);
    doc.setFont("helvetica", "bold");
    doc.text(`${kpi.Value}`, margin + 40, y);
    doc.setFont("helvetica", "normal");
    doc.setTextColor(100, 116, 139);
    doc.text(`(${kpi.Change})`, margin + 40 + doc.getTextWidth(`${kpi.Value}`) + 2, y);
    y += 5;
  });
  y += 3;

  if (lineImage) {
    if (y + 85 > 280) { doc.addPage(); y = margin; }
    doc.setFont("helvetica", "bold");
    doc.setFontSize(11);
    doc.setTextColor(30, 41, 59);
    doc.text("Partnership Growth", margin, y);
    y += 3;
    doc.addImage(lineImage, "PNG", margin + 2, y, usable - 4, 75);
    y += 80;
  }

  if (barImage) {
    if (y + 85 > 280) { doc.addPage(); y = margin; }
    doc.setFont("helvetica", "bold");
    doc.setFontSize(11);
    doc.setTextColor(30, 41, 59);
    doc.text("Industry Distribution", margin, y);
    y += 3;
    doc.addImage(barImage, "PNG", margin + 2, y, usable - 4, 75);
    y += 80;

    if (industryData.length) {
      if (y + 40 > 280) { doc.addPage(); y = margin; }
      const iCols = ["Industry", "Count", "%"];
      const iColW = [80, 30, 20];
      const iRowH = 6;

      doc.setFillColor(99, 102, 241);
      doc.setTextColor(255, 255, 255);
      doc.setFont("helvetica", "bold");
      doc.setFontSize(6.5);
      let ix = margin;
      iCols.forEach((c, i) => {
        doc.rect(ix, y, iColW[i], iRowH, "F");
        doc.text(c, ix + iColW[i] / 2, y + iRowH / 2 + 1, { align: "center" });
        ix += iColW[i];
      });
      y += iRowH;

      industryData.forEach((row, ri) => {
        if (y + iRowH > 280) { doc.addPage(); y = margin; }
        if (ri % 2 === 1) {
          doc.setFillColor(248, 250, 252);
          doc.rect(margin, y, 130, iRowH, "F");
        }
        ix = margin;
        const vals = [String(row.Industry), String(row.Count), String(row.Percentage)];
        vals.forEach((v, ci) => {
          doc.setDrawColor(226, 232, 240);
          doc.setLineWidth(0.1);
          doc.rect(ix, y, iColW[ci], iRowH, "S");
          doc.setFont("helvetica", "normal");
          doc.setFontSize(6);
          doc.setTextColor(51, 65, 85);
          doc.text(v, ix + iColW[ci] / 2, y + iRowH / 2 + 1, { align: "center" });
          ix += iColW[ci];
        });
        y += iRowH;
      });
      y += 4;
    }
  }

  if (y + 30 > 260) { doc.addPage(); y = margin; }
  doc.setFont("helvetica", "bold");
  doc.setFontSize(12);
  doc.setTextColor(30, 41, 59);
  doc.text("Top Partners", margin, y);
  y += 7;

  const cols = ["#", "Partner", "Sector", "Status", "Agreements"];
  const colW = [10, 60, 50, 35, 30];
  const rowH = 7;

  doc.setFillColor(99, 102, 241);
  doc.setTextColor(255, 255, 255);
  doc.setFont("helvetica", "bold");
  doc.setFontSize(7);
  let x = margin;
  cols.forEach((c, i) => {
    doc.rect(x, y, colW[i], rowH, "F");
    doc.text(c, x + colW[i] / 2, y + rowH / 2 + 1.2, { align: "center" });
    x += colW[i];
  });
  y += rowH;

  partnerData.slice(0, 20).forEach((row, ri) => {
    if (y + rowH > 280) { doc.addPage(); y = margin; }
    const isEven = ri % 2 === 1;
    if (isEven) {
      doc.setFillColor(248, 250, 252);
      doc.rect(margin, y, usable, rowH, "F");
    }
    x = margin;
    const values = [String(row["#"]), row.Partner, row.Sector, row.Status, String(row.Agreements)];
    values.forEach((v, ci) => {
      doc.setDrawColor(226, 232, 240);
      doc.setLineWidth(0.1);
      doc.rect(x, y, colW[ci], rowH, "S");
      doc.setFont("helvetica", "normal");
      doc.setFontSize(6.5);
      doc.setTextColor(51, 65, 85);
      doc.text(v, x + colW[ci] / 2, y + rowH / 2 + 1.2, { align: "center" });
      x += colW[ci];
    });
    y += rowH;
  });

  doc.setFontSize(7);
  doc.setTextColor(148, 163, 184);
  doc.text("Analytics Report — Generated by Partnership Management System", pageW / 2, 290, { align: "center" });

  doc.save(`${filename}.pdf`);
}

// ─── PROFESSIONAL EXCEL REPORT ─────────────────────────────────────────────
// Designed as a clean corporate template - suitable for real business use

async function generateExcelReport(
  lineImage: string | null,
  barImage: string | null,
  partnerData: Record<string, any>[],
  kpiSummary: Record<string, any>[],
  industryData: Record<string, any>[],
  filename: string,
): Promise<void> {
  const ExcelJS = (await import("exceljs")).default;

  // Professional color palette
  const NAVY = "FF1E293B";
  const NAVY_DARK = "FF0F172A";
  const SLATE_700 = "FF334155";
  const SLATE_600 = "FF475569";
  const SLATE_500 = "FF64748B";
  const SLATE_300 = "FFCBD5E1";
  const SLATE_200 = "FFE2E8F0";
  const SLATE_100 = "FFF1F5F9";
  const SLATE_50 = "FFF8FAFC";
  const WHITE = "FFFFFFFF";

  // Status colors
  const GREEN_TEXT = "FF059669";
  const GREEN_BG = "FFECFDF5";
  const AMBER_TEXT = "FFD97706";
  const AMBER_BG = "FFFFFBE5";
  const RED_TEXT = "FFDC2626";
  const RED_BG = "FFFEF2F2";

  const wb = new ExcelJS.Workbook();
  wb.creator = "Partnership Management System";
  wb.created = new Date();

  // ── Sheet 1: Executive Summary ──
  const sheet = wb.addWorksheet("Executive Summary", {
    views: [{ state: "frozen", ySplit: 3 }],
  });

  // Clean column widths
  sheet.columns = [
    { key: "a", width: 4 },
    { key: "b", width: 42 },
    { key: "c", width: 16 },
    { key: "d", width: 18 },
    { key: "e", width: 16 },
    { key: "f", width: 18 },
  ];

  // ───────────────────────────────────────────────────────────────────────────────
  // 1. HEADER
  // ───────────────────────────────────────────────────────────────────────────────

  // Row 1: Dark navy header with title and date
  const hRow = sheet.getRow(1);
  hRow.height = 40;

  const hTitle = hRow.getCell(1);
  hTitle.value = "ANALYTICS REPORT";
  hTitle.font = { bold: true, size: 16, color: { argb: WHITE }, name: "Calibri Light" };
  hTitle.alignment = { vertical: "middle", horizontal: "left" };
  hTitle.fill = { type: "pattern", pattern: "solid", fgColor: { argb: NAVY } };
  // Date on right side of same row
  const hDate = hRow.getCell(5);
  hDate.value = getReportDate();
  hDate.font = { size: 10, color: { argb: "FF94A3B8" }, name: "Calibri" };
  hDate.alignment = { vertical: "middle", horizontal: "right" };
  hDate.fill = { type: "pattern", pattern: "solid", fgColor: { argb: NAVY } };
  sheet.mergeCells(1, 1, 1, 6);

  // Row 2: Organization name bar
  const orgRow = sheet.getRow(2);
  orgRow.height = 24;
  const orgCell = orgRow.getCell(1);
  orgCell.value = "Partnership Management System";
  orgCell.font = { size: 10, color: { argb: SLATE_600 }, name: "Calibri" };
  orgCell.alignment = { vertical: "middle" };
  orgCell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: SLATE_50 } };
  orgCell.border = {
    bottom: { style: "thin", color: { argb: SLATE_200 } },
  };
  sheet.mergeCells(2, 1, 2, 6);

  let r = 4;

  // ───────────────────────────────────────────────────────────────────────────────
  // 2. SECTION HELPER
  // ───────────────────────────────────────────────────────────────────────────────

  const writeSectionHeader = (text: string) => {
    const row = sheet.getRow(r);
    row.height = 30;
    const cell = row.getCell(1);
    cell.value = text;
    cell.font = { bold: true, size: 11, color: { argb: NAVY_DARK }, name: "Calibri" };
    cell.alignment = { vertical: "middle" };
    cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: SLATE_100 } };
    cell.border = {
      top: { style: "medium", color: { argb: SLATE_300 } },
      bottom: { style: "thin", color: { argb: SLATE_300 } },
    };
    sheet.mergeCells(r, 1, r, 6);
    r++;
  };

  const writeDataHeader = (headers: string[], cols: number[]) => {
    const row = sheet.getRow(r);
    row.height = 28;
    headers.forEach((h, i) => {
      const cell = row.getCell(cols[i]);
      cell.value = h;
      cell.font = { bold: true, size: 10, color: { argb: WHITE }, name: "Calibri" };
      cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: NAVY } };
      cell.alignment = { vertical: "middle", horizontal: h === "Partner" ? "left" : "center" };
    });
    r++;
  };

  // ───────────────────────────────────────────────────────────────────────────────
  // 3. KEY PERFORMANCE INDICATORS
  // ───────────────────────────────────────────────────────────────────────────────

  writeSectionHeader("Key Performance Indicators");

  // Spacer
  r++;

  // KPI displayed in a clean row layout (side-by-side pairs)
  if (kpiSummary.length >= 4) {
    // Row 1: two KPIs
    const row1 = sheet.getRow(r);
    row1.height = 28;

    // KPI 1
    row1.getCell(2).value = kpiSummary[0].Metric;
    row1.getCell(2).font = { size: 10, color: { argb: SLATE_500 }, name: "Calibri" };
    row1.getCell(2).alignment = { vertical: "middle" };
    row1.getCell(3).value = Number(kpiSummary[0].Value) || kpiSummary[0].Value;
    row1.getCell(3).font = { bold: true, size: 20, color: { argb: NAVY_DARK }, name: "Calibri Light" };
    row1.getCell(3).alignment = { vertical: "middle", horizontal: "left" };
    row1.getCell(3).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // KPI 2
    row1.getCell(5).value = kpiSummary[1].Metric;
    row1.getCell(5).font = { size: 10, color: { argb: SLATE_500 }, name: "Calibri" };
    row1.getCell(5).alignment = { vertical: "middle" };
    row1.getCell(6).value = Number(kpiSummary[1].Value) || kpiSummary[1].Value;
    row1.getCell(6).font = { bold: true, size: 20, color: { argb: NAVY_DARK }, name: "Calibri Light" };
    row1.getCell(6).alignment = { vertical: "middle", horizontal: "left" };
    row1.getCell(6).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    r++;

    // Row 2: two KPIs
    const row2 = sheet.getRow(r);
    row2.height = 28;

    // KPI 3
    row2.getCell(2).value = kpiSummary[2].Metric;
    row2.getCell(2).font = { size: 10, color: { argb: SLATE_500 }, name: "Calibri" };
    row2.getCell(2).alignment = { vertical: "middle" };
    row2.getCell(3).value = Number(kpiSummary[2].Value) || kpiSummary[2].Value;
    row2.getCell(3).font = { bold: true, size: 20, color: { argb: NAVY_DARK }, name: "Calibri Light" };
    row2.getCell(3).alignment = { vertical: "middle", horizontal: "left" };
    row2.getCell(3).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // KPI 4
    row2.getCell(5).value = kpiSummary[3].Metric;
    row2.getCell(5).font = { size: 10, color: { argb: SLATE_500 }, name: "Calibri" };
    row2.getCell(5).alignment = { vertical: "middle" };
    row2.getCell(6).value = Number(kpiSummary[3].Value) || kpiSummary[3].Value;
    row2.getCell(6).font = { bold: true, size: 20, color: { argb: NAVY_DARK }, name: "Calibri Light" };
    row2.getCell(6).alignment = { vertical: "middle", horizontal: "left" };
    row2.getCell(6).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    r++;
  } else {
    // Fallback: clean single-column layout
    kpiSummary.forEach((kpi) => {
      const row = sheet.getRow(r);
      row.height = 24;
      row.getCell(2).value = kpi.Metric;
      row.getCell(2).font = { size: 10, color: { argb: SLATE_600 }, name: "Calibri" };
      row.getCell(2).alignment = { vertical: "middle" };
      row.getCell(3).value = kpi.Value;
      row.getCell(3).font = { bold: true, size: 14, color: { argb: NAVY_DARK }, name: "Calibri" };
      row.getCell(3).alignment = { vertical: "middle", horizontal: "left" };
      row.getCell(3).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };
      r++;
    });
  }

  r++;

  // ───────────────────────────────────────────────────────────────────────────────
  // 4. PARTNERSHIP GROWTH CHART
  // ───────────────────────────────────────────────────────────────────────────────

  if (lineImage) {
    writeSectionHeader("Partnership Growth");

    const imgId = wb.addImage({
      base64: lineImage.replace("data:image/png;base64,", ""),
      extension: "png",
    });
    sheet.addImage(imgId, {
      tl: { col: 0, row: r - 1 },
      ext: { width: 700, height: 270 },
    });
    r += 18;
    r++; // spacer after chart
  }

  // ───────────────────────────────────────────────────────────────────────────────
  // 5. INDUSTRY DISTRIBUTION
  // ───────────────────────────────────────────────────────────────────────────────

  if (barImage) {
    writeSectionHeader("Industry Distribution");

    // Industry data table first (under the section header)
    if (industryData.length) {
      writeDataHeader(
        ["Industry", "Count", "Percentage"],
        [2, 3, 4],
      );

      industryData.forEach((indItem: any, i: number) => {
        const row = sheet.getRow(r);
        row.height = 22;
        const bg = i % 2 === 0 ? WHITE : SLATE_50;

        row.getCell(2).value = indItem.Industry;
        row.getCell(2).font = { size: 10, color: { argb: SLATE_700 }, name: "Calibri" };
        row.getCell(2).alignment = { vertical: "middle" };
        row.getCell(2).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
        row.getCell(2).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

        row.getCell(3).value = indItem.Count;
        row.getCell(3).font = { size: 10, bold: true, color: { argb: SLATE_700 }, name: "Calibri" };
        row.getCell(3).alignment = { vertical: "middle", horizontal: "center" };
        row.getCell(3).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
        row.getCell(3).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

        row.getCell(4).value = indItem.Percentage;
        row.getCell(4).font = { size: 10, color: { argb: SLATE_700 }, name: "Calibri" };
        row.getCell(4).alignment = { vertical: "middle", horizontal: "center" };
        row.getCell(4).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
        row.getCell(4).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

        r++;
      });
    }

    r++; // spacer before chart

    // Bar chart below the data table
    const imgId2 = wb.addImage({
      base64: barImage.replace("data:image/png;base64,", ""),
      extension: "png",
    });
    sheet.addImage(imgId2, {
      tl: { col: 0, row: r - 1 },
      ext: { width: 700, height: 270 },
    });
    r += 18;
    r++; // spacer after chart
  }

  // ───────────────────────────────────────────────────────────────────────────────
  // 6. TOP PARTNERS TABLE
  // ───────────────────────────────────────────────────────────────────────────────

  writeSectionHeader("Top Partners");

  writeDataHeader(
    ["#", "Partner", "Sector", "Status", "Agreements"],
    [1, 2, 3, 4, 5],
  );

  partnerData.slice(0, 50).forEach((item, i) => {
    const excelRow = sheet.getRow(r);
    excelRow.height = 24;
    const bg = i % 2 === 0 ? WHITE : SLATE_50;

    // # column
    excelRow.getCell(1).value = item["#"];
    excelRow.getCell(1).font = { size: 10, color: { argb: SLATE_500 }, name: "Calibri" };
    excelRow.getCell(1).alignment = { vertical: "middle", horizontal: "center" };
    excelRow.getCell(1).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
    excelRow.getCell(1).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // Partner column
    excelRow.getCell(2).value = item.Partner;
    excelRow.getCell(2).font = { size: 10, bold: true, color: { argb: SLATE_700 }, name: "Calibri" };
    excelRow.getCell(2).alignment = { vertical: "middle" };
    excelRow.getCell(2).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
    excelRow.getCell(2).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // Sector column
    excelRow.getCell(3).value = item.Sector;
    excelRow.getCell(3).font = { size: 10, color: { argb: SLATE_600 }, name: "Calibri" };
    excelRow.getCell(3).alignment = { vertical: "middle" };
    excelRow.getCell(3).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
    excelRow.getCell(3).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // Status with professional badge coloring
    excelRow.getCell(4).value = item.Status;
    const status = (item.Status || "").toLowerCase();
    if (status === "terminated" || status === "inactive" || status === "expired") {
      excelRow.getCell(4).font = { size: 10, bold: true, color: { argb: RED_TEXT }, name: "Calibri" };
      excelRow.getCell(4).fill = { type: "pattern", pattern: "solid", fgColor: { argb: RED_BG } };
    } else if (status === "active" || status === "approved") {
      excelRow.getCell(4).font = { size: 10, bold: true, color: { argb: GREEN_TEXT }, name: "Calibri" };
      excelRow.getCell(4).fill = { type: "pattern", pattern: "solid", fgColor: { argb: GREEN_BG } };
    } else if (status === "pending" || status === "review") {
      excelRow.getCell(4).font = { size: 10, bold: true, color: { argb: AMBER_TEXT }, name: "Calibri" };
      excelRow.getCell(4).fill = { type: "pattern", pattern: "solid", fgColor: { argb: AMBER_BG } };
    } else {
      excelRow.getCell(4).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
    }
    excelRow.getCell(4).alignment = { vertical: "middle", horizontal: "center" };
    excelRow.getCell(4).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    // Agreements column
    excelRow.getCell(5).value = item.Agreements;
    excelRow.getCell(5).font = { size: 10, bold: true, color: { argb: SLATE_700 }, name: "Calibri" };
    excelRow.getCell(5).alignment = { vertical: "middle", horizontal: "center" };
    excelRow.getCell(5).fill = { type: "pattern", pattern: "solid", fgColor: { argb: bg } };
    excelRow.getCell(5).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };

    r++;
  });

  // ───────────────────────────────────────────────────────────────────────────────
  // 7. FOOTER
  // ───────────────────────────────────────────────────────────────────────────────

  r = sheet.rowCount + 2;
  const fRow = sheet.getRow(r);
  fRow.height = 24;
  const fCell = fRow.getCell(1);
  fCell.value = `Generated ${getReportTimestamp()}  |  Partnership Management System`;
  fCell.font = { size: 9, color: { argb: SLATE_500 }, name: "Calibri", italic: true };
  fCell.alignment = { vertical: "middle", horizontal: "center" };
  sheet.mergeCells(r, 1, r, 6);

  // ───────────────────────────────────────────────────────────────────────────────
  // 8. RAW DATA SHEET
  // ───────────────────────────────────────────────────────────────────────────────

  const dataSheet = wb.addWorksheet("Raw Data", {
    views: [{ state: "frozen", ySplit: 1 }],
  });

  dataSheet.columns = [
    { key: "a", width: 6 },
    { key: "b", width: 38 },
    { key: "c", width: 30 },
    { key: "d", width: 18 },
    { key: "e", width: 14 },
  ];

  const rh = dataSheet.getRow(1);
  rh.height = 26;
  ["#", "Partner", "Sector", "Status", "Agreements"].forEach((h, i) => {
    const cell = rh.getCell(i + 1);
    cell.value = h;
    cell.font = { bold: true, size: 10, color: { argb: WHITE }, name: "Calibri" };
    cell.fill = { type: "pattern", pattern: "solid", fgColor: { argb: NAVY } };
    cell.alignment = { vertical: "middle", horizontal: "center" };
  });

  partnerData.forEach((row, i) => {
    const dr = dataSheet.getRow(i + 2);
    dr.getCell(1).value = row["#"];
    dr.getCell(2).value = row.Partner;
    dr.getCell(3).value = row.Sector;
    dr.getCell(4).value = row.Status;
    dr.getCell(5).value = row.Agreements;

    [1, 2, 3, 4, 5].forEach((ci) => {
      dr.getCell(ci).font = { size: 10, color: { argb: SLATE_700 }, name: "Calibri" };
      dr.getCell(ci).border = { bottom: { style: "thin", color: { argb: SLATE_200 } } };
      if (i % 2 === 1) {
        dr.getCell(ci).fill = { type: "pattern", pattern: "solid", fgColor: { argb: SLATE_50 } };
      }
    });
  });

  // ───────────────────────────────────────────────────────────────────────────────
  // 9. EXPORT
  // ───────────────────────────────────────────────────────────────────────────────

  const buffer = (await wb.xlsx.writeBuffer()) as ArrayBuffer;
  downloadBlob(
    new Blob([buffer], { type: "application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" }),
    `${filename}.xlsx`,
  );
}



// ─── SINGLE-PAGE WORD (DOCX) REPORT ────────────────────────────────────────

async function generateDocReport(
  lineImage: string | null,
  barImage: string | null,
  partnerData: Record<string, any>[],
  kpiSummary: Record<string, any>[],
  industryData: Record<string, any>[],
  filename: string,
): Promise<void> {
  // Compact table
  function createTable(
    headers: string[],
    rows: Record<string, any>[],
    colKeys: string[],
    headerWidths: number[],
  ): Table {
    const tableRows: TableRow[] = [];

    tableRows.push(
      new TableRow({
        tableHeader: true,
        children: headers.map(
          (h, i) =>
            new TableCell({
              width: { size: headerWidths[i], type: WidthType.PERCENTAGE },
              shading: { type: "clear" as any, fill: "1E293B", color: "auto" },
              verticalAlign: "center",
              children: [
                new Paragraph({
                  alignment: AlignmentType.CENTER,
                  spacing: { before: 20, after: 20 },
                  children: [
                    new TextRun({ text: h, bold: true, color: "FFFFFF", size: 16, font: "Calibri" }),
                  ],
                }),
              ],
            }),
        ),
      }),
    );

    rows.slice(0, 30).forEach((row, i) => {
      tableRows.push(
        new TableRow({
          children: colKeys.map(
            (key, ci) =>
              new TableCell({
                width: { size: headerWidths[ci], type: WidthType.PERCENTAGE },
                shading: i % 2 === 1 ? { type: "clear" as any, fill: "F8FAFC", color: "auto" } : undefined,
                verticalAlign: "center",
                children: [
                  new Paragraph({
                    spacing: { before: 10, after: 10 },
                    children: [
                      new TextRun({
                        text: String(row[key] ?? ""),
                        size: 16,
                        font: "Calibri",
                        color: "334155",
                        bold: key === "Partner" || key === "Status",
                      }),
                    ],
                  }),
                ],
              }),
          ),
        }),
      );
    });

    return new Table({
      width: { size: 100, type: WidthType.PERCENTAGE },
      borders: {
        top: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
        bottom: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
        left: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
        right: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
        insideHorizontal: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
        insideVertical: { style: BorderStyle.SINGLE, size: 1, color: "E2E8F0" },
      },
      rows: tableRows,
    });
  }

  // Compact section header with thin underline
  function sectionTitle(text: string): Paragraph {
    return new Paragraph({
      spacing: { before: 120, after: 40 },
      border: {
        bottom: { style: BorderStyle.SINGLE, size: 4, color: "1E293B", space: 1 },
      },
      children: [
        new TextRun({
          text: text,
          size: 22,
          bold: true,
          color: "1E293B",
          font: "Calibri",
        }),
      ],
    });
  }

  const children: any[] = [];

  // ── COMPACT HEADER BAR ──
  children.push(
    new Paragraph({
      spacing: { after: 20 },
      shading: { type: "clear", fill: "1E293B", color: "auto" },
      children: [
        new TextRun({
          text: "ANALYTICS REPORT",
          size: 28,
          bold: true,
          color: "FFFFFF",
          font: "Calibri",
        }),
      ],
    }),
  );

  children.push(
    new Paragraph({
      spacing: { before: 0, after: 80 },
      children: [
        new TextRun({
          text: `Partnership Management System  |  ${getReportDate()}`,
          size: 16,
          color: "64748B",
          font: "Calibri",
        }),
      ],
    }),
  );

  // ── KPI ──
  children.push(sectionTitle("Key Performance Indicators"));

  kpiSummary.forEach((kpi, i) => {
    children.push(
      new Paragraph({
        spacing: { before: 20, after: 20 },
        children: [
          new TextRun({
            text: `${kpi.Metric}:  `,
            size: 18,
            bold: true,
            color: "475569",
            font: "Calibri",
          }),
          new TextRun({
            text: `${kpi.Value}`,
            size: 20,
            bold: true,
            color: "1E293B",
            font: "Calibri",
          }),
        ],
      }),
    );
  });

  // ── PARTNERSHIP GROWTH CHART (compact) ──
  if (lineImage) {
    children.push(sectionTitle("Partnership Growth"));

    const imgBuffer = Uint8Array.from(atob(lineImage.split(",")[1]), (c) => c.charCodeAt(0));
    const { ImageRun } = await import("docx");
    children.push(
      new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 30, after: 30 },
        children: [
          new ImageRun({
            data: imgBuffer,
            transformation: { width: 420, height: 180 },
            type: "png",
          }),
        ],
      }),
    );
  }

  // ── INDUSTRY DISTRIBUTION (chart + table) ──
  if (barImage) {
    children.push(sectionTitle("Industry Distribution"));

    if (industryData.length) {
      children.push(
        new Paragraph({
          spacing: { before: 20, after: 40 },
          children: [
            new TextRun({
              text: "Industry Breakdown",
              size: 18,
              bold: true,
              color: "334155",
              font: "Calibri",
            }),
          ],
        }),
      );

      children.push(
        createTable(
          ["Industry", "Count", "Percentage"],
          industryData as Record<string, any>[],
          ["Industry", "Count", "Percentage"],
          [40, 30, 30],
        ),
      );
    }

    const imgBuffer2 = Uint8Array.from(atob(barImage.split(",")[1]), (c) => c.charCodeAt(0));
    const { ImageRun } = await import("docx");
    children.push(
      new Paragraph({
        alignment: AlignmentType.CENTER,
        spacing: { before: 30, after: 30 },
        children: [
          new ImageRun({
            data: imgBuffer2,
            transformation: { width: 420, height: 180 },
            type: "png",
          }),
        ],
      }),
    );
  }

  // ── TOP PARTNERS ──
  children.push(sectionTitle("Top Partners"));

  children.push(
    createTable(
      ["#", "Partner", "Sector", "Status", "Agreements"],
      partnerData.slice(0, 30) as Record<string, any>[],
      ["#", "Partner", "Sector", "Status", "Agreements"],
      [8, 32, 28, 18, 14],
    ),
  );

  // ── COMPACT FOOTER ──
  children.push(
    new Paragraph({
      spacing: { before: 40 },
      alignment: AlignmentType.CENTER,
      children: [
        new TextRun({
          text: `Generated ${getReportTimestamp()}  |  Partnership Management System`,
          size: 14,
          color: "94A3B8",
          font: "Calibri",
          italics: true,
        }),
      ],
    }),
  );

  // ── BUILD DOCUMENT ──
  const doc = new Document({
    creator: "Partnership Management System",
    title: "Analytics Report",
    styles: {
      default: {
        document: {
          run: {
            font: "Calibri",
            size: 18,
          },
        },
      },
    },
    sections: [{
      properties: {
        page: {
          margin: {
            top: convertInchesToTwip(0.5),
            bottom: convertInchesToTwip(0.4),
            left: convertInchesToTwip(0.6),
            right: convertInchesToTwip(0.6),
          },
        },
      },
      children,
    }],
  });

  const buffer = await Packer.toBlob(doc);
  downloadBlob(buffer as Blob, `${filename}.docx`);
}

// ─── MAIN EXPORT ───────────────────────────────────────────────────────────

export function useAnalyticsReport() {
  async function generateReport(
    format: "pdf" | "excel" | "doc",
    lineChartInstance: any | null,
    barChartInstance: any | null,
    partnerData: Record<string, any>[],
    kpiSummary: Record<string, any>[],
    industryData: Record<string, any>[],
  ): Promise<void> {
    await nextTick();

    const lineImage = captureChartImage(lineChartInstance);
    const barImage = captureChartImage(barChartInstance);
    const dateStr = new Date().toISOString().slice(0, 10);
    const filename = `analytics_report_${dateStr}`;

    switch (format) {
      case "pdf":
        generatePdfReport(lineImage, barImage, partnerData, kpiSummary, industryData, filename);
        break;
      case "excel":
        await generateExcelReport(lineImage, barImage, partnerData, kpiSummary, industryData, filename);
        break;
      case "doc":
        await generateDocReport(lineImage, barImage, partnerData, kpiSummary, industryData, filename);
        break;
    }
  }

  return { generateReport };
}
