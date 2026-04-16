// autofill/suggestion color
(function () {
  const inputs = document.querySelectorAll(".form-group input");

  function toggleFilledClass(el) {
    if (el.value && el.value.trim() !== "") el.classList.add("filled");
    else el.classList.remove("filled");
  }

  inputs.forEach((input) => {
    let lastVal = input.value;
    let rafId = null;

    const checkAndToggle = () => {
      if (input.value !== lastVal) {
        lastVal = input.value;
        toggleFilledClass(input);
      }
    };

    input.addEventListener("input", checkAndToggle);
    input.addEventListener("change", checkAndToggle);
    input.addEventListener("paste", () => setTimeout(checkAndToggle, 0));
    input.addEventListener("blur", checkAndToggle);

    function startPolling() {
      function poll() {
        checkAndToggle();
        rafId = requestAnimationFrame(poll);
      }
      if (!rafId) poll();
    }
    function stopPolling() {
      if (rafId) {
        cancelAnimationFrame(rafId);
        rafId = null;
      }
    }

    input.addEventListener("focus", startPolling);
    input.addEventListener("focusout", () => {
      checkAndToggle();
      stopPolling();
    });

    toggleFilledClass(input);
    setTimeout(checkAndToggle, 200);
  });

  // Block form submit if unit is 0 or negative
  const form = document.querySelector("form");
  const unitInput = document.getElementById("units");
  if (form && unitInput) {
    unitInput.addEventListener("keydown", (e) => {
      if (["e", "E", "+", "-", "."].includes(e.key)) e.preventDefault();
    });
    form.addEventListener("submit", (e) => {
      const val = parseFloat(unitInput.value);
      if (!val || val <= 0) {
        e.preventDefault();
        unitInput.setCustomValidity("Please enter units greater than 0.");
        unitInput.reportValidity();
      } else {
        unitInput.setCustomValidity("");
      }
    });
    unitInput.addEventListener("input", () => {
      unitInput.value = unitInput.value.replace(/[^0-9]/g, "");
      unitInput.setCustomValidity("");
    });
  }
})();

// ── Shared PDF builder — returns jsPDF instance ──
function buildBillPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF({ orientation: "portrait", unit: "mm", format: "a4" });
  const W = 210, H = 297;
  const ml = 15, mr = 15;
  const cW = W - ml - mr;

  const navy   = [13,  71, 116];
  const teal   = [0,  150, 136];
  const accent = [2,  136, 209];
  const white  = [255, 255, 255];
  const light  = [245, 248, 252];
  const light2 = [235, 242, 250];
  const border = [200, 215, 230];
  const dark   = [30,  40,  55];
  const muted  = [100, 120, 145];

  // Page background
  doc.setFillColor(...light);
  doc.rect(0, 0, W, H, "F");

  // Header
  doc.setFillColor(...navy);
  doc.rect(0, 0, W, 42, "F");
  doc.setFillColor(...teal);
  doc.rect(0, 0, 6, 42, "F");

  // Icon — ebill.png image inside circle
  doc.setFillColor(...accent);
  doc.circle(ml + 12, 21, 11, "F");
  doc.setFillColor(255, 220, 50);
  doc.circle(ml + 12, 21, 8, "F");
  if (window._ebillImgData) {
    doc.addImage(window._ebillImgData, "PNG", ml + 4.5, 13, 15, 15);
  }

  // Title
  doc.setTextColor(...white);
  doc.setFontSize(22);
  doc.setFont("helvetica", "bold");
  doc.text("ELECTRICITY BILL", ml + 28, 18);
  doc.setFontSize(9);
  doc.setFont("helvetica", "normal");
  doc.setTextColor(180, 210, 240);
  doc.text("Official Consumer E-Bill Receipt", ml + 28, 25);
  doc.text(billData.date, ml + 28, 32);

  // Bill No
  const billNo = "BILL-" + Date.now().toString().slice(-6);
  doc.setFontSize(8.5);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(180, 210, 240);
  doc.text(billNo, W - mr, 18, { align: "right" });
  doc.setFont("helvetica", "normal");
  doc.setFontSize(8);
  doc.text("Computer Generated", W - mr, 25, { align: "right" });

  let y = 52;

  // Consumer info cards
  const cardH = 20, cardW = (cW - 5) / 2;
  [["DISTRIBUTOR / PROVIDER", billData.provider], ["CONSUMER NAME", billData.name]].forEach(([label, val], i) => {
    const cx = ml + i * (cardW + 5);
    doc.setFillColor(210, 220, 235);
    doc.roundedRect(cx + 0.8, y + 0.8, cardW, cardH, 3, 3, "F");
    doc.setFillColor(...white);
    doc.roundedRect(cx, y, cardW, cardH, 3, 3, "F");
    doc.setFillColor(...teal);
    doc.roundedRect(cx, y, 3.5, cardH, 2, 2, "F");
    doc.rect(cx + 1.5, y, 2, cardH, "F");
    doc.setFontSize(7);
    doc.setFont("helvetica", "bold");
    doc.setTextColor(...muted);
    doc.text(label, cx + 8, y + 7);
    doc.setFontSize(10.5);
    doc.setFont("helvetica", "bold");
    doc.setTextColor(...dark);
    doc.text(String(val), cx + 8, y + 15.5);
  });

  y += cardH + 10;

  // Section heading
  doc.setFillColor(...accent);
  doc.rect(ml, y, 3, 7, "F");
  doc.setFontSize(9.5);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(...navy);
  doc.text("CHARGE BREAKDOWN", ml + 6, y + 5.5);
  doc.setDrawColor(...border);
  doc.setLineWidth(0.3);
  doc.line(ml + 52, y + 3.5, ml + cW, y + 3.5);

  y += 12;

  // Table header
  const col1W = cW * 0.70, col2W = cW * 0.30;
  doc.setFillColor(...navy);
  doc.roundedRect(ml, y, cW, 10, 2, 2, "F");
  doc.setFontSize(9);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(...white);
  doc.text("Particulars", ml + 5, y + 7);
  doc.text("Amount (Rs.)", ml + col1W + col2W / 2, y + 7, { align: "center" });

  y += 10;

  // Table rows
  const rows = [
    ["Total Unit Consumed",                                    billData.unit + " Units"],
    ["Billing Month",                                          billData.month],
    ["Fixed Charge  (Meter Rent)",                             "Rs. " + billData.fixedCharge],
    ["Energy Charge",                                          "Rs. " + billData.energyCharge],
    ["Wheeling Charge (" + billData.wheelingRate + " / Unit)", "Rs. " + billData.wCharge],
    ["Fuel Adjustment Charge  (F.A.C)",                        "Rs. " + billData.fCharge],
    ["Electricity Duty  (" + billData.eDutyRate + "%)",        "Rs. " + billData.eDutyCharge],
  ];

  rows.forEach((row, idx) => {
    const rH = 11;
    doc.setFillColor(...(idx % 2 === 0 ? white : light2));
    doc.rect(ml, y, cW, rH, "F");
    doc.setDrawColor(...border);
    doc.setLineWidth(0.2);
    doc.line(ml, y + rH, ml + cW, y + rH);
    doc.setFontSize(9);
    doc.setFont("helvetica", "normal");
    doc.setTextColor(...dark);
    doc.text(row[0], ml + 5, y + 7.5);
    doc.setFont("helvetica", "bold");
    doc.setTextColor(...navy);
    doc.text(row[1], ml + col1W + col2W / 2, y + 7.5, { align: "center" });
    y += rH;
  });

  // Table total row (with decimal)
  const rH = 11;
  doc.setFillColor(13, 71, 116, 0.12);
  doc.setFillColor(220, 232, 245);
  doc.rect(ml, y, cW, rH, "F");
  doc.setDrawColor(...navy);
  doc.setLineWidth(0.5);
  doc.line(ml, y, ml + cW, y);
  doc.line(ml, y + rH, ml + cW, y + rH);
  doc.setFontSize(9.5);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(...navy);
  doc.text("Total Amount", ml + 5, y + 7.5);
  doc.text("Rs. " + billData.total, ml + col1W + col2W / 2, y + 7.5, { align: "center" });
  y += rH;

  doc.setDrawColor(...border);
  doc.setLineWidth(0.4);
  doc.rect(ml, y - (rows.length + 1) * 11, cW, (rows.length + 1) * 11, "S");

  y += 10;

  // ── Total Bill Section ──
  const roundedTotal = Math.round(parseFloat(billData.total.replace(/,/g, "")) / 10) * 10;
  const totalH = 14;

  // Shadow
  doc.setFillColor(160, 185, 210);
  doc.roundedRect(ml + 1, y + 1, cW, totalH, 3, 3, "F");

  // Card
  doc.setFillColor(...navy);
  doc.roundedRect(ml, y, cW, totalH, 3, 3, "F");

  // Left — label
  doc.setFontSize(9.5);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(...white);
  doc.text("Total Bill Amount", ml + 6, y + 9.5);

  // Right — highlighted amount pill
  const amtText = "Rs. " + roundedTotal;
  doc.setFillColor(...teal);
  doc.roundedRect(ml + cW - 42, y + 3, 37, 8, 2, 2, "F");
  doc.setFontSize(10);
  doc.setFont("helvetica", "bold");
  doc.setTextColor(...white);
  doc.text(amtText, ml + cW - 23.5, y + 9, { align: "center" });

  y += totalH + 10;

  // Footer
  doc.setFillColor(...navy);
  doc.rect(0, H - 16, W, 16, "F");
  doc.setFillColor(...teal);
  doc.rect(0, H - 16, W, 1.5, "F");
  doc.setFontSize(7.5);
  doc.setFont("helvetica", "normal");
  doc.setTextColor(180, 210, 240);
  doc.text("This is a computer-generated bill. No signature required.", W / 2, H - 9, { align: "center" });
  doc.text("Generated by Electricity Bill Calculator  |  " + billData.date, W / 2, H - 4, { align: "center" });

  return doc;
}

// Preload ebill.png as base64
window._ebillImgData = null;
(function () {
  const img = new Image();
  img.crossOrigin = "anonymous";
  img.onload = function () {
    const canvas = document.createElement("canvas");
    canvas.width = img.width;
    canvas.height = img.height;
    canvas.getContext("2d").drawImage(img, 0, 0);
    window._ebillImgData = canvas.toDataURL("image/png");
  };
  img.src = "../default img/ebill.png";
})();

// Download
document.querySelector(".btn.download")?.addEventListener("click", () => {
  buildBillPDF().save("electricity-bill-" + (billData.month || "bill") + ".pdf");
});
