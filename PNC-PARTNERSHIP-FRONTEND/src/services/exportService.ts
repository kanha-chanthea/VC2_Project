// Note: exceljs, docx, and jspdf are dynamically imported only when needed (~1.7MB savings)

// ─── Types ───────────────────────────────────────────────────────────────────

export type ColumnType = 'string' | 'number' | 'currency' | 'date';

export interface ExportColumn {
  header: string;
  accessor: (row: Record<string, any>) => string;
  type?: ColumnType;
}

export interface ExportOptions {
  moduleName: string;
  title: string;
  columns: ExportColumn[];
  data: Record<string, any>[];
  format: 'csv' | 'excel' | 'doc' | 'pdf';
  filters?: string;
  exportType: 'filtered';
}

// ─── Helpers ─────────────────────────────────────────────────────────────────

function sanitizeCsvValue(value: string): string {
  const str = String(value ?? '');
  if (str.includes(',') || str.includes('"') || str.includes('\n') || str.includes('\r')) {
    return `"${str.replace(/"/g, '""')}"`;
  }
  return str;
}

function formatExportDate(): string {
  return new Date().toLocaleString('en-US', {
    year: 'numeric', month: 'long', day: 'numeric',
    hour: '2-digit', minute: '2-digit',
  });
}

function formatCellDate(val: string): string {
  // Try to parse ISO/YMD dates into a readable format
  const d = new Date(val);
  if (!isNaN(d.getTime()) && val.includes('-')) {
    return d.toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
  }
  return val;
}

function getCellValue(row: Record<string, any>, col: ExportColumn): string {
  const raw = col.accessor(row);
  if (col.type === 'date') return formatCellDate(raw);
  if (col.type === 'currency') {
    const num = parseFloat(raw);
    if (!isNaN(num)) return `$${num.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    return raw;
  }
  return raw;
}

function getCellNumber(row: Record<string, any>, col: ExportColumn): number | null {
  if (col.type === 'number' || col.type === 'currency') {
    const num = parseFloat(col.accessor(row));
    if (!isNaN(num)) return num;
  }
  return null;
}

function buildReportMeta(options: ExportOptions): string[] {
  const meta: string[] = [];
  meta.push(`Module: ${options.moduleName}`);
  meta.push(`Export type: Filtered`);
  meta.push(`Exported: ${formatExportDate()}`);
  if (options.filters) meta.push(`Filters: ${options.filters}`);
  meta.push(`Total records: ${options.data.length}`);
  return meta;
}

function downloadBlob(blob: Blob, filename: string): void {
  const url = URL.createObjectURL(blob);
  const a = document.createElement('a');
  a.href = url;
  a.download = filename;
  document.body.appendChild(a);
  a.click();
  document.body.removeChild(a);
  setTimeout(() => URL.revokeObjectURL(url), 1000);
}

// ─── CSV Generation ──────────────────────────────────────────────────────────

function generateCsv(options: ExportOptions): Blob {
  const header = options.columns.map((c) => sanitizeCsvValue(c.header)).join(',');
  const body = options.data
    .map((row) => options.columns.map((c) => sanitizeCsvValue(c.accessor(row))).join(','))
    .join('\n');
  const content = `\ufeff${header}\n${body}`;
  return new Blob([content], { type: 'text/csv;charset=utf-8;' });
}

// ─── Excel (.xlsx) Generation using ExcelJS ─────────────────────────────────

async function generateExcel(options: ExportOptions): Promise<Blob> {
  const ExcelJS = (await import('exceljs')).default;
  const workbook = new ExcelJS.Workbook();
  workbook.creator = 'Partnership Management System';
  workbook.created = new Date();
  workbook.modified = new Date();

  const sheet = workbook.addWorksheet(options.moduleName, {
    views: [{ state: 'frozen', ySplit: 1 }], // Freeze first row
  });

  // Define columns with auto-width calculation
  const colWidths = options.columns.map((col) => {
    const headerLen = col.header.length;
    let maxDataLen = 0;
    for (const row of options.data.slice(0, 100)) {
      const val = col.accessor(row);
      maxDataLen = Math.max(maxDataLen, val.length);
    }
    // Give more width for currency columns, standard for dates
    const minWidth = col.type === 'currency' ? 14 : col.type === 'date' ? 14 : 10;
    return Math.min(Math.max(Math.max(headerLen, maxDataLen) + 3, minWidth), 60);
  });

  sheet.columns = options.columns.map((col, i) => ({
    header: col.header,
    key: `col_${i}`,
    width: colWidths[i],
  }));

  // Header row styling
  const headerRow = sheet.getRow(1);
  headerRow.height = 24;
  headerRow.font = { bold: true, color: { argb: 'FFFFFFFF' }, size: 11, name: 'Calibri' };
  headerRow.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FF1E40AF' } };
  headerRow.alignment = { vertical: 'middle', horizontal: 'center' };
  headerRow.border = {
    bottom: { style: 'thin', color: { argb: 'FF1E3A5F' } },
  };

  // Data rows
  options.data.forEach((rowData, rowIndex) => {
    const row = sheet.addRow([]);
    row.height = 20;

    options.columns.forEach((col, colIndex) => {
      const cell = row.getCell(colIndex + 1);
      const rawValue = col.accessor(rowData);

      // Set typed values for proper formatting
      if (col.type === 'number' || col.type === 'currency') {
        const num = parseFloat(rawValue);
        cell.value = isNaN(num) ? rawValue : num;
        cell.numFmt = col.type === 'currency' ? '$#,##0.00' : '#,##0.##';
        cell.alignment = { vertical: 'middle', horizontal: 'right' };
      } else if (col.type === 'date') {
        const d = new Date(rawValue);
        cell.value = isNaN(d.getTime()) ? rawValue : d;
        cell.numFmt = 'mmm dd, yyyy';
        cell.alignment = { vertical: 'middle', horizontal: 'center' };
      } else {
        cell.value = rawValue;
        cell.alignment = { vertical: 'middle' };
      }

      // Font
      cell.font = { name: 'Calibri', size: 10, color: { argb: 'FF333333' } };

      // Alternating row colors
      if (rowIndex % 2 === 1) {
        cell.fill = { type: 'pattern', pattern: 'solid', fgColor: { argb: 'FFF8FAFC' } };
      }

      // Borders
      cell.border = {
        top: { style: 'thin', color: { argb: 'FFE2E8F0' } },
        bottom: { style: 'thin', color: { argb: 'FFE2E8F0' } },
        left: { style: 'thin', color: { argb: 'FFE2E8F0' } },
        right: { style: 'thin', color: { argb: 'FFE2E8F0' } },
      };
    });
  });

  // Auto filter
  const lastCol = String.fromCharCode(64 + options.columns.length);
  const lastRow = options.data.length + 1;
  sheet.autoFilter = { from: { row: 1, column: 1 }, to: { row: lastRow, column: options.columns.length } };

  // Write metadata
  sheet.addRow([]);
  const metaRow1 = sheet.addRow(['Report: ' + options.title]);
  metaRow1.font = { bold: true, size: 11, color: { argb: 'FF1E293B' } };
  sheet.addRow(['Module: ' + options.moduleName]).font = { size: 10, color: { argb: 'FF64748B' } };
  sheet.addRow(['Exported: ' + formatExportDate()]).font = { size: 10, color: { argb: 'FF64748B' } };
  if (options.filters) {
    sheet.addRow(['Filters: ' + options.filters]).font = { size: 10, color: { argb: 'FF64748B' } };
  }
  sheet.addRow(['Total records: ' + options.data.length]).font = { size: 10, color: { argb: 'FF64748B' } };

  // Validate workbook: writeBuffer will throw if corrupt
  const buffer = await workbook.xlsx.writeBuffer();
  return new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet' });
}

// ─── Word (.docx) Generation using docx ─────────────────────────────────────

async function generateWord(options: ExportOptions): Promise<Blob> {
  const { Document, Packer, Paragraph, TextRun, Table, TableRow, TableCell,
          WidthType, AlignmentType, Header, Footer,
          PageNumber, HeadingLevel, ShadingType, convertInchesToTwip } = await import('docx');
  type DocxTableRow = InstanceType<typeof TableRow>;
  const metaLines = buildReportMeta(options);

  // Build table
  const tableRows: DocxTableRow[] = [];

  // Header row
  tableRows.push(
    new TableRow({
      tableHeader: true,
      children: options.columns.map(
        (col) =>
          new TableCell({
            width: { size: Math.round(100 / options.columns.length), type: WidthType.PERCENTAGE },
            shading: { type: ShadingType.CLEAR, fill: '1E40AF', color: 'auto' },
            children: [
              new Paragraph({
                alignment: AlignmentType.CENTER,
                children: [new TextRun({ text: col.header, bold: true, color: 'FFFFFF', size: 18, font: 'Calibri' })],
              }),
            ],
          })
      ),
    })
  );

  // Data rows
  options.data.forEach((rowData, rowIndex) => {
    const isEven = rowIndex % 2 === 1;
    tableRows.push(
      new TableRow({
        children: options.columns.map(
          (col) =>
            new TableCell({
              width: { size: Math.round(100 / options.columns.length), type: WidthType.PERCENTAGE },
              shading: isEven ? { type: ShadingType.CLEAR, fill: 'F8FAFC', color: 'auto' } : undefined,
              children: [
                new Paragraph({
                  spacing: { before: 40, after: 40 },
                  alignment: col.type === 'currency' || col.type === 'number' ? AlignmentType.RIGHT : col.type === 'date' ? AlignmentType.CENTER : AlignmentType.LEFT,
                  children: [new TextRun({ text: getCellValue(rowData, col), size: 18, font: 'Calibri', color: '333333' })],
                }),
              ],
            })
        ),
      })
    );
  });

  const doc = new Document({
    creator: 'Partnership Management System',
    title: options.title,
    description: `${options.moduleName} export`,
    styles: {
      default: {
        document: {
          run: { font: 'Calibri', size: 22 },
          paragraph: { spacing: { after: 120 } },
        },
      },
    },
    sections: [
      {
        properties: {
          page: {
            margin: { top: convertInchesToTwip(0.8), bottom: convertInchesToTwip(0.8), left: convertInchesToTwip(0.8), right: convertInchesToTwip(0.8) },
          },
        },
        headers: {
          default: new Header({
            children: [
              new Paragraph({
                alignment: AlignmentType.RIGHT,
                children: [new TextRun({ text: options.title, size: 16, color: '94A3B8', italics: true })],
              }),
            ],
          }),
        },
        footers: {
          default: new Footer({
            children: [
              new Paragraph({
                alignment: AlignmentType.CENTER,
                spacing: { before: 120 },
                children: [
                  new TextRun({ text: `${options.moduleName} — Generated by Partnership Management System`, size: 16, color: '94A3B8' }),
                  new TextRun({ text: ' | Page ', size: 16, color: '94A3B8' }),
                  new TextRun({ children: [PageNumber.CURRENT], size: 16, color: '94A3B8' }),
                  new TextRun({ text: ' of ', size: 16, color: '94A3B8' }),
                  new TextRun({ children: [PageNumber.TOTAL_PAGES], size: 16, color: '94A3B8' }),
                ],
              }),
            ],
          }),
        },
        children: [
          // Title
          new Paragraph({
            heading: HeadingLevel.HEADING_1,
            spacing: { after: 60 },
            children: [new TextRun({ text: options.title, size: 36, bold: true, color: '1E293B', font: 'Calibri Light' })],
          }),

          // Metadata
          ...metaLines.map(
            (line) =>
              new Paragraph({
                spacing: { after: 40 },
                children: [new TextRun({ text: line, size: 18, color: '64748B', font: 'Calibri' })],
              })
          ),

          // Spacer
          new Paragraph({ spacing: { after: 200 }, children: [] }),

          // Table
          new Table({
            width: { size: 100, type: WidthType.PERCENTAGE },
            rows: tableRows,
          }),
        ],
      },
    ],
  });

  const buffer = await Packer.toBlob(doc);
  return new Blob([buffer], { type: 'application/vnd.openxmlformats-officedocument.wordprocessingml.document' });
}

// ─── PDF Generation (auto-download using jsPDF) ──────────────────────────

/** Wrap text so each line has at most `maxWords` words */
function wrapPdfText(text: string, maxWords: number = 8): string {
  if (!text) return text;
  const lines = text.split('\n');
  const wrappedLines = lines.map(line => {
    const words = line.trim().split(/\s+/).filter(w => w.length > 0);
    if (words.length === 0) return line;
    if (words.length <= maxWords) return line;
    const result: string[] = [];
    for (let i = 0; i < words.length; i += maxWords) {
      result.push(words.slice(i, i + maxWords).join(' '));
    }
    return result.join('\n');
  });
  return wrappedLines.join('\n');
}

async function generatePdf(options: ExportOptions): Promise<void> {
  const jsPDF = (await import('jspdf')).default;
  const colCount = options.columns.length;
  const useLandscape = colCount > 6;

  const doc = new jsPDF({
    orientation: useLandscape ? 'landscape' : 'portrait',
    unit: 'mm',
    format: 'a4',
  });

  const pageWidth = doc.internal.pageSize.getWidth();
  const pageHeight = doc.internal.pageSize.getHeight();
  const margin = 18;
  const usableWidth = pageWidth - margin * 2;
  const cellPad = 2; // internal cell padding

  // ── Layout ────────────────────────────────────────────────────────────────
  // Title
  doc.setFont('helvetica', 'bold');
  doc.setFontSize(16);
  doc.setTextColor(30, 41, 59);
  doc.text(options.title, margin, 22);

  // Subtitle
  doc.setFont('helvetica', 'normal');
  doc.setFontSize(9);
  doc.setTextColor(100, 116, 139);
  doc.text(`${options.moduleName} — Filtered Export`, margin, 29);

  // Separator line
  doc.setDrawColor(30, 64, 175);
  doc.setLineWidth(0.6);
  doc.line(margin, 32, pageWidth - margin, 32);

  // Meta info
  doc.setFontSize(8);
  doc.setTextColor(100, 116, 139);
  const metaLines = buildReportMeta(options);
  let yPos = 38;
  metaLines.forEach((line) => {
    doc.text(line, margin, yPos);
    yPos += 4;
  });
  yPos += 6;

  // ── Column widths ─────────────────────────────────────────────────────────
  const headerTexts = options.columns.map((c) => c.header);
  const wrappedRows = options.data.map((row) =>
    options.columns.map((col) => wrapPdfText(getCellValue(row, col), 8)),
  );

  // Compute column widths
  const colWidths = options.columns.map((col, i) => {
    const headerLen = col.header.length * 1.8;
    let maxData = headerLen;
    for (const row of options.data) {
      const val = col.accessor(row);
      maxData = Math.max(maxData, val.length * 1.6);
    }
    return Math.min(Math.max(maxData + 5, 14), 55);
  });
  // Normalize to fit usableWidth
  const totalWidth = colWidths.reduce((a, b) => a + b, 0);
  const finalWidths = totalWidth > usableWidth
    ? colWidths.map((w) => (w / totalWidth) * usableWidth)
    : colWidths;

  const baseRowH = 7;
  const lineH = 4.5;

  // ── Draw table with page breaks ──────────────────────────────────────────
  let currentPage = 1;
  let y = yPos;

  function drawFooter() {
    doc.setFontSize(7);
    doc.setTextColor(148, 163, 184);
    doc.text(
      `${options.moduleName} — Generated by Partnership Management System | Page ${currentPage}`,
      pageWidth / 2,
      pageHeight - 12,
      { align: 'center' },
    );
  }

  function checkPageBreak(needed: number): void {
    if (y + needed > pageHeight - 14) {
      drawFooter();
      doc.addPage();
      currentPage++;
      y = margin + 5;
      drawHeader();
    }
  }

  function drawHeader() {
    let x = margin;
    headerTexts.forEach((text, i) => {
      // Header background
      doc.setFillColor(30, 64, 175);
      doc.setDrawColor(226, 232, 240);
      doc.setLineWidth(0.15);
      doc.rect(x, y, finalWidths[i], baseRowH, 'FD');
      // Header text
      doc.setFont('helvetica', 'bold');
      doc.setFontSize(7);
      doc.setTextColor(255, 255, 255);
      doc.text(text, x + finalWidths[i] / 2, y + baseRowH / 2 + 1.2, { align: 'center' });
      x += finalWidths[i];
    });
    y += baseRowH;
  }

  function drawCell(x: number, y: number, w: number, h: number, text: string, align: 'left' | 'center' | 'right') {
    // Border
    doc.setDrawColor(226, 232, 240);
    doc.setLineWidth(0.1);
    doc.rect(x, y, w, h, 'S');

    // Text
    doc.setFont('helvetica', 'normal');
    doc.setFontSize(6.5);
    doc.setTextColor(51, 65, 85);

    const lines = text.split('\n');
    const lineCount = lines.length;
    const totalTextH = lineCount * 3.5;
    const startY = y + (h - totalTextH) / 2 + 2.5;

    lines.forEach((line, li) => {
      const lineY = startY + li * 3.5;
      if (align === 'right') {
        doc.text(line, x + w - cellPad, lineY, { align: 'right' });
      } else if (align === 'center') {
        doc.text(line, x + w / 2, lineY, { align: 'center' });
      } else {
        doc.text(line, x + cellPad, lineY, { align: 'left' });
      }
    });
  }

  // Draw initial header
  drawHeader();

  // Draw data rows
  wrappedRows.forEach((row, rowIndex) => {
    // Calculate row height based on max line count
    const lineCounts = row.map((cell) => Math.max(1, cell.split('\n').length));
    const maxLines = Math.max(...lineCounts);
    const rowHeight = baseRowH + (maxLines - 1) * lineH;

    const isEven = rowIndex % 2 === 1;
    checkPageBreak(rowHeight);

    let x = margin;
    row.forEach((cellText, colIndex) => {
      const col = options.columns[colIndex];
      let align: 'left' | 'center' | 'right' = 'left';
      if (col.type === 'number' || col.type === 'currency') align = 'right';
      else if (col.type === 'date') align = 'center';

      // Alternating row fill
      if (isEven) {
        doc.setFillColor(248, 250, 252);
        doc.rect(x, y, finalWidths[colIndex], rowHeight, 'F');
      }

      drawCell(x, y, finalWidths[colIndex], rowHeight, cellText, align);
      x += finalWidths[colIndex];
    });
    y += rowHeight;
  });

  // Footer on last page
  drawFooter();

  // Auto-download
  const moduleSlug = options.moduleName.toLowerCase().replace(/\s+/g, '-');
  const dateStr = new Date().toISOString().slice(0, 10);
  doc.save(`${moduleSlug}_filtered_${dateStr}.pdf`);
}

// ─── Public API ──────────────────────────────────────────────────────────────

export const ExportService = {
  async export(options: ExportOptions): Promise<void> {
    const moduleSlug = options.moduleName.toLowerCase().replace(/\s+/g, '-');
    const date = new Date().toISOString().slice(0, 10);
    const filename = `${moduleSlug}_filtered_${date}`;

    switch (options.format) {
      case 'csv': {
        const blob = generateCsv(options);
        downloadBlob(blob, `${filename}.csv`);
        break;
      }

      case 'excel': {
        try {
          const blob = await generateExcel(options);
          downloadBlob(blob, `${filename}.xlsx`);
        } catch (err) {
          console.error('Excel generation failed:', err);
          throw new Error('Failed to generate Excel file. Please try again.');
        }
        break;
      }

      case 'doc': {
        try {
          const blob = await generateWord(options);
          downloadBlob(blob, `${filename}.docx`);
        } catch (err) {
          console.error('Word generation failed:', err);
          throw new Error('Failed to generate Word document. Please try again.');
        }
        break;
      }

      case 'pdf': {
        try {
          await generatePdf(options);
        } catch (err) {
          console.error('PDF generation failed:', err);
          throw new Error('Failed to generate PDF. Please try again.');
        }
        break;
      }
    }
  },

  buildFilterDescription(activeFilters: Record<string, string | undefined>): string {
    const parts: string[] = [];
    for (const [key, value] of Object.entries(activeFilters)) {
      if (value) parts.push(`${key}: ${value}`);
    }
    return parts.length > 0 ? parts.join(', ') : '';
  },
};
