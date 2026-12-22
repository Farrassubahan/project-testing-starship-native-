(function () {
    "use strict";

    var appShell = document.getElementById("appShell");
    var collapseBtn = document.getElementById("sidebarCollapseBtn");
    var mobileMenuTrigger = document.getElementById("mobileMenuTrigger");
    var sidebarNav = document.getElementById("sidebarNav");
    var sidebarBackdrop = document.getElementById("sidebarBackdrop");

    // 1. Desktop sidebar collapse
    if (appShell && collapseBtn) {
        var savedCollapsed = window.localStorage.getItem("niagadesk_sidebar_collapsed") === "1";
        if (savedCollapsed && window.innerWidth > 900) {
            appShell.classList.add("is-sidebar-collapsed");
            collapseBtn.setAttribute("aria-expanded", "false");
        }

        collapseBtn.addEventListener("click", function () {
            var collapsed = appShell.classList.toggle("is-sidebar-collapsed");
            collapseBtn.setAttribute("aria-expanded", collapsed ? "false" : "true");
            window.localStorage.setItem("niagadesk_sidebar_collapsed", collapsed ? "1" : "0");
        });
    }

    // 2. Mobile drawer navigation with Escape + focus return
    function closeMobileDrawer(restoreFocus) {
        if (!sidebarNav || !mobileMenuTrigger) return;
        sidebarNav.classList.remove("is-open");
        if (sidebarBackdrop) {
            sidebarBackdrop.classList.remove("is-visible");
            sidebarBackdrop.hidden = true;
        }
        mobileMenuTrigger.setAttribute("aria-expanded", "false");
        if (restoreFocus) {
            mobileMenuTrigger.focus();
        }
    }

    function openMobileDrawer() {
        if (!sidebarNav || !mobileMenuTrigger) return;
        sidebarNav.classList.add("is-open");
        if (sidebarBackdrop) {
            sidebarBackdrop.hidden = false;
            sidebarBackdrop.classList.add("is-visible");
        }
        mobileMenuTrigger.setAttribute("aria-expanded", "true");
        var firstLink = sidebarNav.querySelector("a.nav-link");
        if (firstLink) {
            firstLink.focus();
        }
    }

    if (mobileMenuTrigger && sidebarNav) {
        mobileMenuTrigger.addEventListener("click", function () {
            if (sidebarNav.classList.contains("is-open")) {
                closeMobileDrawer(true);
            } else {
                openMobileDrawer();
            }
        });

        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener("click", function () {
                closeMobileDrawer(true);
            });
        }

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && sidebarNav.classList.contains("is-open")) {
                closeMobileDrawer(true);
            }
        });
    }

    // 3. Accessible delete confirmation modal (<dialog>)
    var confirmDialog = document.getElementById("confirmDialog");
    var confirmMessage = document.getElementById("confirmDialogMessage");
    var confirmCancelBtn = document.getElementById("confirmCancelBtn");
    var confirmSubmitBtn = document.getElementById("confirmSubmitBtn");
    var pendingForm = null;
    var lastTrigger = null;

    document.querySelectorAll("form.js-confirm-delete").forEach(function (form) {
        form.addEventListener("submit", function (event) {
            if (form.dataset.confirmed === "1") {
                return;
            }
            event.preventDefault();
            pendingForm = form;
            lastTrigger = document.activeElement;
            if (confirmDialog && typeof confirmDialog.showModal === "function") {
                if (confirmMessage) {
                    confirmMessage.textContent = form.dataset.confirmMessage || "Apakah Anda yakin ingin menghapus data ini?";
                }
                confirmDialog.showModal();
            } else {
                form.dataset.confirmed = "1";
                form.submit();
            }
        });
    });

    if (confirmDialog && confirmCancelBtn && confirmSubmitBtn) {
        confirmCancelBtn.addEventListener("click", function () {
            confirmDialog.close();
            if (lastTrigger && typeof lastTrigger.focus === "function") {
                lastTrigger.focus();
            }
        });

        confirmSubmitBtn.addEventListener("click", function () {
            if (pendingForm) {
                pendingForm.dataset.confirmed = "1";
                confirmSubmitBtn.disabled = true;
                confirmSubmitBtn.textContent = "Menghapus...";
                pendingForm.submit();
            }
        });

        confirmDialog.addEventListener("cancel", function () {
            if (lastTrigger && typeof lastTrigger.focus === "function") {
                lastTrigger.focus();
            }
        });
    }

    // 4. Form submission loading state feedback
    document.querySelectorAll("form").forEach(function (form) {
        if (form.classList.contains("js-confirm-delete")) return;
        form.addEventListener("submit", function () {
            var submitBtn = form.querySelector('button[type="submit"][data-loading-text]');
            if (submitBtn) {
                submitBtn.setAttribute("aria-busy", "true");
                submitBtn.textContent = submitBtn.dataset.loadingText || "Memproses...";
                submitBtn.disabled = true;
            }
        });
    });

    // 5. Dynamic order items calculator on orders/create
    var itemsContainer = document.getElementById("orderItemsContainer");
    var addOrderItemBtn = document.getElementById("addOrderItemBtn");
    var orderItemTemplate = document.getElementById("orderItemTemplate");
    var orderGrandTotalEl = document.getElementById("orderGrandTotal");

    function formatRupiah(num) {
        return "Rp " + Math.round(num).toLocaleString("id-ID");
    }

    function recalcOrderTotals() {
        if (!itemsContainer || !orderGrandTotalEl) return;
        var grandTotal = 0;
        var rows = itemsContainer.querySelectorAll(".order-item-row");
        rows.forEach(function (row) {
            var select = row.querySelector(".js-item-select");
            var qtyInput = row.querySelector(".js-item-qty");
            var subtotalEl = row.querySelector(".js-item-subtotal");
            var price = 0;
            if (select && select.selectedOptions.length > 0) {
                price = parseFloat(select.selectedOptions[0].dataset.price || "0");
            }
            var qty = Math.max(0, parseInt((qtyInput && qtyInput.value) || "0", 10) || 0);
            var subtotal = price * qty;
            grandTotal += subtotal;
            if (subtotalEl) {
                subtotalEl.textContent = formatRupiah(subtotal);
            }
        });
        orderGrandTotalEl.textContent = formatRupiah(grandTotal);

        var removeButtons = itemsContainer.querySelectorAll(".js-remove-item");
        removeButtons.forEach(function (btn) {
            btn.disabled = rows.length <= 1;
        });
    }

    if (itemsContainer && addOrderItemBtn && orderItemTemplate) {
        itemsContainer.addEventListener("change", function (event) {
            if (event.target.classList.contains("js-item-select") || event.target.classList.contains("js-item-qty")) {
                recalcOrderTotals();
            }
        });

        itemsContainer.addEventListener("input", function (event) {
            if (event.target.classList.contains("js-item-qty")) {
                recalcOrderTotals();
            }
        });

        itemsContainer.addEventListener("click", function (event) {
            var btn = event.target.closest(".js-remove-item");
            if (!btn) return;
            var rows = itemsContainer.querySelectorAll(".order-item-row");
            if (rows.length <= 1) return;
            var row = btn.closest(".order-item-row");
            if (row) {
                row.remove();
                recalcOrderTotals();
            }
        });

        addOrderItemBtn.addEventListener("click", function () {
            var clone = orderItemTemplate.content.cloneNode(true);
            var uniqueIdx = Date.now() + Math.floor(Math.random() * 1000);
            var sel = clone.querySelector("select");
            var selLabel = clone.querySelector(".order-item-product label");
            var qty = clone.querySelector("input");
            var qtyLabel = clone.querySelector(".order-item-qty label");
            if (sel && selLabel) {
                sel.id = "item-product-" + uniqueIdx;
                selLabel.setAttribute("for", sel.id);
            }
            if (qty && qtyLabel) {
                qty.id = "item-qty-" + uniqueIdx;
                qtyLabel.setAttribute("for", qty.id);
            }
            itemsContainer.appendChild(clone);
            recalcOrderTotals();
        });

        recalcOrderTotals();
    }
})();
