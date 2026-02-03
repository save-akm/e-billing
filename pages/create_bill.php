<?php
require_once '../includes/config.php';

// Auth check
if (!isset($_SESSION['logged_in']) || $_SESSION['logged_in'] !== true) {
    header('Location: login.php');
    exit;
}

// Vendor only
if ($_SESSION['role'] !== 'vendor') {
    header('Location: main.php');
    exit;
}

// Category whitelist
$categoryLabels = [
    'material' => 'Material',
    'general' => 'General Purchase',
    'others' => 'Others'
];

$category = $_GET['category'] ?? 'general';
if (!array_key_exists($category, $categoryLabels)) {
    $category = 'general';
}

$title = 'แสดงบิลทั้งหมด - ' . $categoryLabels[$category];

// Extra head assets
$extra_head = '
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
';

include '../includes/head.php';
include '../includes/header.php';
?>

<main id="app-content" class="w-full mx-auto p-4 flex-grow flex flex-col">
    <div class="card bg-base-100 shadow-xl w-full overflow-hidden flex-1">
        <div class="card-body flex flex-col flex-1 min-h-0">
            <div class="text-sm breadcrumbs">
                <ul>
                    <li><a href="main.php">หน้าหลัก</a></li>
                    <li><a href="show_bill.php?category=<?= htmlspecialchars($category) ?>">แสดงบิลทั้งหมด</a></li>
                    <li>สร้างบิล</li>
                    <li>
                        <?= htmlspecialchars($categoryLabels[$category]) ?>
                    </li>
                </ul>
            </div>
            <div x-data="{ openModal:false }" class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-blue-secondary">Billing Information <span
                        class="text-2xl font-bold text-base-content/50">Report</span></h1>
                <button type="button" @click="openModal = true"
                    class="btn bg-color-success hover:bg-color-success-hover text-white">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Add Item
                </button>

                <dialog class="modal" x-ref="dialog" @close="openModal=false"
                    x-effect="openModal ? $refs.dialog.showModal() : $refs.dialog.close()">

                    <div id="modal-add-item" class="modal-box overflow-y-auto bg-base-200"
                        style="max-width: none; width: 92%;">
                        <input type="text"
                            style="position:fixed; top:0; left:0; width:1px; height:1px; padding:0; border:none; outline:none; opacity:0; background:transparent;"
                            autofocus>

                        <div class="overflow-x-auto space-y-4 p-6 bg-white rounded-box h-full" x-data="selectInvoice()"
                            x-init="load(); initFlatpickr()">
                            <form @submit.prevent="load()" class="flex flex-wrap gap-2 items-end">
                                <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">Start Date (Invoice)</span>
                                    </label>
                                    <div class="relative w-full">
                                        <input x-model="start_date" id="start_date_invoice" type="text"
                                            autocomplete="off" class="input input-bordered w-full"
                                            placeholder="วัน-เดือน-ปี" />
                                        <div id="start_date_invoice_container"
                                            class="absolute top-full left-0 z-50 mt-1"></div>
                                    </div>
                                </div>

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">End Date (Invoice)</span>
                                    </label>
                                    <div class="relative w-full">
                                        <input x-model="end_date" id="end_date_invoice" type="text" autocomplete="off"
                                            class="input input-bordered w-full" placeholder="วัน-เดือน-ปี" />
                                        <div id="end_date_invoice_container" class="absolute top-full left-0 z-50 mt-1">
                                        </div>
                                    </div>
                                </div>

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">Invoice No. (From)</span>
                                    </label>
                                    <input x-model="search_invoice" type="text" class="input input-bordered w-full"
                                        placeholder="ค้นหาเลขที่ Invoice" />
                                </div>

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">Invoice No. (To)</span>
                                    </label>
                                    <input x-model="search_invoice_to" type="text" class="input input-bordered w-full"
                                        placeholder="ค้นหาเลขที่ Invoice" />
                                </div>

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">Status</span>
                                    </label>
                                    <input x-model="search_status" type="text" class="input input-bordered w-full"
                                        placeholder="Status ใน Packing PO status" />
                                </div>

                                <div class="form-control flex-1 min-w-[180px]">
                                    <label class="label">
                                        <span class="label-text font-semibold">View</span>
                                    </label>
                                    <input x-model="search_view" type="text" class="input input-bordered w-full"
                                        placeholder="Invoice / PO" />
                                </div>

                                <div class="flex gap-2 items-end ml-auto">
                                    <div class="dropdown">
                                        <label tabindex="0" class="btn btn-primary"
                                            :class="{'btn-disabled': !hasSelected()}">
                                            Set WHT
                                        </label>
                                        <ul tabindex="0"
                                            class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-52 z-[100]">
                                            <li><a @click="setWHT('ค่าบริการ', '3%')">ค่าบริการ</a></li>
                                            <li><a @click="setWHT('ค่าเช่า', '5%')">ค่าเช่า</a></li>
                                            <li><a @click="setWHT('ค่าขนส่ง', '1%')">ค่าขนส่ง</a></li>
                                        </ul>
                                    </div>
                                    <button type="button" @click="clear()" class="btn btn-accent">
                                        Export
                                    </button>
                                    <button type="submit"
                                        class="btn bg-color-button hover:bg-color-button-hover text-white">
                                        <i data-lucide="search" class="w-4 h-4"></i> ค้นหา
                                    </button>
                                    <button type="button" @click="clear()" class="btn bg-color-button-clear">
                                        ล้างค่า
                                    </button>
                                </div>
                            </form>

                            <div>
                                <table class="table table-zebra2">
                                    <!-- head -->
                                    <thead class="bg-blue-primary">
                                        <tr>
                                            <th class="cursor-pointer">
                                                <label>
                                                    <input type="checkbox" class="checkbox checkbox-success" />
                                                </label>
                                            </th>
                                            <th class="text-slate-800 bg-blue-primary">No</th>
                                            <th class="text-slate-800 bg-blue-primary">Invoice Date</th>
                                            <th class="text-slate-800 bg-blue-primary">Invoice No.</th>
                                            <th class="text-slate-800 bg-blue-primary">PO No.</th>
                                            <th class="text-slate-800 bg-blue-primary">PO Item</th>
                                            <th class="text-slate-800 bg-blue-primary">Description</th>
                                            <th class="text-slate-800 bg-blue-primary">เลขที่ใบรับของ</th>
                                            <th class="text-slate-800 bg-blue-primary">วันที่รับของ</th>
                                            <th class="text-slate-800 bg-blue-primary">Type</th>
                                            <th class="text-slate-800 bg-blue-primary">Qty</th>
                                            <th class="text-slate-800 bg-blue-primary">Amount (Before VAT)</th>
                                            <th class="text-slate-800 bg-blue-primary">VAT Amount</th>
                                            <th class="text-slate-800 bg-blue-primary">Total Amount</th>
                                            <th class="text-slate-800 bg-color-WHT-Header">Type of WHT</th>
                                            <th class="text-slate-800 bg-color-WHT-Header">WHT Rate</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <template x-for="(bill,index) in bills" :key="bill.id">
                                            <tr class="hover" :class="{'bg-[#E8F5E9]': bill.selected}">
                                                <th class="cursor-pointer">
                                                    <label>
                                                        <input type="checkbox" class="checkbox checkbox-success"
                                                            x-model="bill.selected"
                                                            @change="if(!bill.selected){ bill.wht_type=''; bill.wht_rate=''; }" />
                                                    </label>
                                                </th>
                                                <td class="text-center" x-text="index+1"></td>
                                                <td class="text-center" x-text="formatDate(bill.invoice_date)"></td>
                                                <td x-text="bill.invoice_no"></td>
                                                <td x-text="bill.po_no"></td>
                                                <td x-text="bill.po_item"></td>
                                                <td x-text="bill.description"></td>
                                                <td x-text="bill.receipt_no"></td>
                                                <td class="text-center" x-text="formatDate(bill.receipt_date)"></td>
                                                <td class="text-center" x-text="bill.type"></td>
                                                <td class="text-right" x-text="bill.qty"></td>
                                                <td class="text-right" x-text="formatMoney(bill.amount)"></td>
                                                <td class="text-right" x-text="formatMoney(bill.vat_amount)"></td>
                                                <td class="text-right font-medium"
                                                    x-text="formatMoney(bill.total_amount)"></td>
                                                <td class="text-center" x-text="bill.wht_type"></td>
                                                <td class="text-center" x-text="bill.wht_rate"></td>
                                            </tr>
                                        </template>

                                        <tr x-show="bills.length === 0">
                                            <td colspan="12" class="text-center py-8 opacity-50">
                                                ไม่พบข้อมูล
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                            <div>
                                <div class="modal-action">
                                    <button class="btn bg-button-cancel hover:bg-button-cancel-hover"
                                        @click="openModal = false; clear()">
                                        ยกเลิก
                                    </button>
                                    <button class="btn bg-button-confirm hover:bg-button-confirm-hover text-white"
                                        @click="confirm()" :disabled="!canConfirm()">
                                        ยืนยันการเลือกข้อมูล
                                    </button>
                                </div>
                            </div>
                </dialog>
            </div>
            <div class="flex-1 flex flex-col min-h-0" x-data="createBill()" x-init="load()"
                @add-invoice-items.window="addItems($event.detail)">
                <div class="flex-1 overflow-y-auto space-y-4 px-1 pb-2 flex flex-col">
                    <form @submit.prevent="load()"
                        class="grid grid-cols-1 md:grid-cols-4 xl:grid-cols-6 gap-4 items-end">
                        <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Supplier Number</span>
                            </label>
                            <input x-model="search_billing" type="text" class="input input-bordered w-full"
                                placeholder="Supplier Number" />
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Billing Number</span>
                            </label>
                            <input x-model="search_billing" type="text" class="input input-bordered w-full"
                                placeholder="Auto run from system" />
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Billing Date</span>
                            </label>
                            <div class="relative w-full">
                                <input x-model="search_date" id="bill_date_picker" type="text" autocomplete="off"
                                    class="input input-bordered w-full" placeholder="วัน-เดือน-ปี" />
                                <div id="bill_date_picker_container" class="absolute top-full left-0 z-50 mt-1"></div>
                            </div>
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Name of the biller</span>
                            </label>
                            <input x-model="search_billing" type="text" class="input input-bordered w-full"
                                placeholder="Auto run from system" />
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">E-mail of the biller</span>
                            </label>
                            <input x-model="search_billing" type="text" class="input input-bordered w-full"
                                placeholder="Auto run from system" />
                        </div>

                        <div class="form-control w-full">
                            <label class="label">
                                <span class="label-text font-semibold">Telephone of the biller</span>
                            </label>
                            <input x-model="search_billing" type="text" class="input input-bordered w-full"
                                placeholder="Auto run from system" />
                        </div>
                    </form>

                    <div class="overflow-x-auto flex-1 min-h-0">
                        <table class="table table-compact w-full relative">
                            <thead>
                                <tr>
                                    <th class="text-slate-800 bg-blue-primary">Action</th>
                                    <th class="text-slate-800 bg-blue-primary">No</th>
                                    <th class="text-slate-800 bg-blue-primary">Invoice Date</th>
                                    <th class="text-slate-800 bg-blue-primary">Invoice No</th>
                                    <th class="text-slate-800 bg-blue-primary">PO NO.</th>
                                    <th class="text-slate-800 bg-blue-primary">เลขที่ใบรับของ</th>
                                    <th class="text-slate-800 bg-blue-primary">วันที่รับของ</th>
                                    <th class="text-slate-800 bg-blue-primary">Amount (Before VAT)</th>
                                    <th class="text-slate-800 bg-blue-primary">VAT Amount</th>
                                    <th class="text-slate-800 bg-blue-primary">Total Amount</th>
                                    <th class="bg-color-WHT-Header text-slate-800">Type of WHT</th>
                                    <th class="bg-color-WHT-Header text-slate-800">WTH Rate</th>
                                    <th class="bg-color-WHT-Header text-slate-800">Base WHT</th>
                                    <th class="bg-color-WHT-Header text-slate-800">WHT Amount</th>
                                    <th class="bg-color-WHT-Header text-slate-800">Net Amount</th>
                                </tr>
                            </thead>
                            <tbody x-show="billItems.length > 0">
                                <template x-for="(item, index) in billItems" :key="item.invoice_no">
                                    <tr class="hover">
                                        <td>
                                            <div class="dropdown dropdown-right">
                                                <label tabindex="0" class="btn btn-sm btn-ghost">
                                                    ...
                                                </label>
                                                <ul tabindex="0"
                                                    class="dropdown-content menu p-2 shadow bg-base-100 rounded-box w-52 z-[1]">
                                                    <li><a><i data-lucide="eye" class="w-4 h-4"></i> View</a></li>
                                                    <li><a><i data-lucide="edit" class="w-4 h-4"></i> Edit</a></li>
                                                    <li><a @click="removeItem(index)" class="text-error"><i
                                                                data-lucide="trash-2" class="w-4 h-4"></i> Delete</a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </td>
                                        <td class="text-center" x-text="index + 1"></td>
                                        <td class="text-center" x-text="formatDate(item.invoice_date)"></td>
                                        <td x-text="item.invoice_no"></td>
                                        <td x-text="item.po_no"></td>
                                        <td x-text="item.receipt_no"></td>
                                        <td class="text-center" x-text="formatDate(item.receipt_date)"></td>
                                        <td class="text-right" x-text="formatMoney(item.amount)"></td>
                                        <td class="text-right" x-text="formatMoney(item.vat_amount)"></td>
                                        <td class="text-right" x-text="formatMoney(item.total_amount)"></td>
                                        <td class="text-center" x-text="item.wht_type"></td>
                                        <td class="text-center" x-text="item.wht_rate"></td>
                                        <td class="text-right" x-text="formatMoney(item.wht_base)"></td>
                                        <td class="text-right" x-text="formatMoney(item.wht_amount)"></td>
                                        <td class="text-right font-bold" x-text="formatMoney(item.net_amount)"></td>
                                    </tr>
                                </template>
                            </tbody>
                            <tbody x-show="billItems.length === 0">
                                <tr>
                                    <td colspan="15" class="text-center py-8 opacity-50">
                                        ไม่มีข้อมูล
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="flex justify-center">
                        <div class="btn-group">
                            <button type="button" class="btn btn-sm" @click="prevPage"
                                :disabled="pagination.current_page === 1">«</button>
                            <button type="button" class="btn btn-sm btn-active"
                                x-text="pagination.current_page"></button>
                            <button type="button" class="btn btn-sm" @click="nextPage"
                                :disabled="pagination.current_page >= pagination.total_pages">»</button>
                        </div>
                    </div>

                </div>

                <h2 class="card-title text-blue-secondary">Remark (หมายเหตุ)</h2>
                <textarea x-model="remark" placeholder="ระบุหมายเหตุ"
                    class="textarea textarea-bordered textarea-lg w-full h-32 focus:outline-none focus:ring-0"></textarea>
            </div>
        </div>
    </div>

    <script>
        function initFlatpickr() {
            const configs = [
                {
                    id: "#bill_date",
                    opts: {
                        locale: "th",
                        dateFormat: "d/m/Y",
                        defaultDate: new Date()
                    }
                },
                {
                    id: "#start_date_invoice",
                    opts: {
                        locale: "th",
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        allowInput: true,
                        altInputClass: 'input input-bordered w-full',
                        static: true,
                        appendTo: document.getElementById('start_date_invoice_container')
                    }
                },
                {
                    id: "#end_date_invoice",
                    opts: {
                        locale: "th",
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        allowInput: true,
                        altInputClass: 'input input-bordered w-full',
                        static: true,
                        appendTo: document.getElementById('end_date_invoice_container')
                    }
                },
                {
                    id: "#bill_date_picker",
                    opts: {
                        locale: "th",
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        allowInput: true,
                        altInputClass: 'input input-bordered w-full',
                        static: true,
                        appendTo: document.getElementById('bill_date_picker_container')
                    }
                }
            ];

            configs.forEach(config => {
                const el = document.querySelector(config.id);
                if (el) {
                    if (el._flatpickr) {
                        el._flatpickr.destroy();
                    }
                    flatpickr(el, config.opts);
                }
            });
        }

        // Still keep global listener for non-SPA reloads or manual calls
        if (window.flatpickr) {
            initFlatpickr();
        } else {
            document.addEventListener("DOMContentLoaded", initFlatpickr);
        }

        function selectInvoice() {
            return {
                bills: [],
                start_date: '',
                end_date: '',
                search_invoice: '',
                search_invoice_to: '',
                search_status: '',
                search_view: '',
                load() {
                    fetch('../mock/invoice.json')
                        .then(res => res.json())
                        .then(data => {
                            let filtered = data;

                            // Filter by Date Range (Invoice Date)
                            if (this.start_date) {
                                filtered = filtered.filter(item => item.invoice_date >= this.start_date);
                            }
                            if (this.end_date) {
                                filtered = filtered.filter(item => item.invoice_date <= this.end_date);
                            }

                            // Filter by Invoice No Range
                            if (this.search_invoice) {
                                filtered = filtered.filter(item => item.invoice_no === this.search_invoice);
                            }
                            if (this.search_invoice_to) {
                                filtered = filtered.filter(item => item.invoice_no === this.search_invoice_to);
                            }

                            // Filter by "View" (General Search for Invoice or PO)
                            if (this.search_view) {
                                const v = this.search_view.toLowerCase();
                                filtered = filtered.filter(item =>
                                    (item.invoice_no && item.invoice_no.toLowerCase().includes(v)) ||
                                    (item.po_no && item.po_no.toLowerCase().includes(v))
                                );
                            }

                            // Status - Skipping as mock data has no status field

                            this.bills = filtered.map(item => ({ ...item, selected: false }));
                        })
                        .catch(err => console.error(err));
                },
                clear() {
                    this.start_date = '';
                    this.end_date = '';
                    this.search_invoice = '';
                    this.load();
                },

                formatMoney(v) {
                    return Number(v).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })
                },

                formatDate(d) {
                    if (!d || d === '-') return '-'
                    return new Date(d).toLocaleDateString('th-TH')
                },

                hasSelected() {
                    return this.bills.some(b => b.selected);
                },

                setWHT(type, rate) {
                    this.bills.forEach(bill => {
                        if (bill.selected) {
                            bill.wht_type = type;
                            bill.wht_rate = rate;
                        }
                    });

                    if (document.activeElement) {
                        document.activeElement.blur();
                    }
                },

                canConfirm() {
                    const selected = this.bills.filter(b => b.selected);
                    return selected.length > 0 && selected.every(b => b.wht_type && b.wht_rate);
                },

                confirm() {
                    const selected = this.bills.filter(b => b.selected);
                    this.$dispatch('add-invoice-items', selected);
                    this.openModal = false;
                    this.clear();
                }
            }
        }

        function createBill() {
            return {
                remark: '',
                search_billing: '',
                search_date: '',
                search_status: '',
                billItems: [],
                pagination: {
                    current_page: 1,
                    per_page: 10,
                    total: 0,
                    total_pages: 1
                },

                init() {
                    // this.load(); // Standard load if needed
                },

                addItems(newItems) {
                    newItems.forEach(newItem => {
                        let existing = this.billItems.find(b => b.invoice_no === newItem.invoice_no);

                        if (existing) {
                            // Aggregate
                            existing.amount += Number(newItem.amount);
                            existing.vat_amount += Number(newItem.vat_amount);
                            existing.total_amount += Number(newItem.total_amount);
                            // WHT logic - assuming uniform WHT for same invoice or recalculate? 
                            // User set WHT for these items. 
                            // If user adds items to existing invoice with DIFFERENT WHT? 
                            // For simplicity, we assume consistent WHT or overwrite.
                            // Let's take the latest WHT settings
                            existing.wht_type = newItem.wht_type;
                            existing.wht_rate = newItem.wht_rate;
                        } else {
                            // Create new entry
                            this.billItems.push({
                                invoice_no: newItem.invoice_no,
                                invoice_date: newItem.invoice_date,
                                po_no: newItem.po_no, // taking first
                                receipt_no: newItem.receipt_no, // taking first
                                receipt_date: newItem.receipt_date, // taking first
                                amount: Number(newItem.amount),
                                vat_amount: Number(newItem.vat_amount),
                                total_amount: Number(newItem.total_amount),
                                wht_type: newItem.wht_type,
                                wht_rate: newItem.wht_rate,
                                wht_base: 0,
                                wht_amount: 0,
                                net_amount: 0
                            });
                            existing = this.billItems[this.billItems.length - 1];
                        }

                        // Recalculate WHT and Net
                        // Base WHT = Total Amount before VAT (amount)
                        existing.wht_base = existing.amount;

                        // Parse Rate (3% -> 0.03)
                        let rateVal = parseFloat(existing.wht_rate.replace('%', ''));
                        if (isNaN(rateVal)) rateVal = 0;

                        existing.wht_amount = existing.wht_base * (rateVal / 100);
                        existing.net_amount = existing.total_amount - existing.wht_amount;
                    });
                },

                removeItem(index) {
                    this.billItems.splice(index, 1);
                },

                load() {
                    // Legacy load or keep if fetching existing bills allowed? 
                    // For "Create Bill", usually starts empty?
                    // Retaining minimal load logic if needed
                },
                resetSearch() {
                    // ...
                },
                prevPage() { },
                nextPage() { },

                formatMoney(v) {
                    return Number(v).toLocaleString(undefined, {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    })
                },

                formatDate(d) {
                    if (!d || d === '-') return '-'
                    return new Date(d).toLocaleDateString('th-TH')
                }
            }
        }
    </script>
</main>


<?php include '../includes/footer.php'; ?>



</body>

</html>