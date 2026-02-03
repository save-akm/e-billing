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


<main id="app-content" class="w-full mx-auto p-4 flex-grow space-y-4 2xl:space-y-6">
    <div class="text-sm breadcrumbs mb-2">
        <ul>
            <li><a href="main.php">หน้าหลัก</a></li>
            <li>แสดงบิลทั้งหมด</li>
            <li><?= htmlspecialchars($categoryLabels[$category]) ?></li>
        </ul>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5 gap-4">
        <!-- สร้างใบวางบิล -->
        <a href="create_bill.php?category=<?= htmlspecialchars($category) ?>" class="w-full flex items-center gap-4 px-5 py-4
           bg-base-100 border border-base-200 rounded-xl
           shadow-sm hover:shadow-md hover:-translate-y-0.5
           transition-all cursor-pointer">
            <div class="p-3 rounded-xl bg-secondary/10 border border-secondary/30">
                <i data-lucide="file-plus" class="w-7 h-7 text-secondary"></i>
            </div>
            <span class="text-lg font-semibold leading-none">
                สร้างใบวางบิล
            </span>
        </a>

        <!-- รอตรวจสอบ -->
        <button class="w-full flex items-center gap-4 px-5 py-4
           bg-base-100 border border-base-200 rounded-xl
           shadow-sm hover:shadow-md hover:-translate-y-0.5
           transition-all cursor-pointer" onclick="cancel_modal.showModal()">
            <div class="p-3 rounded-xl bg-warning/10 border border-warning/30">
                <i data-lucide="clock" class="w-7 h-7 text-warning"></i>
            </div>
            <span class="text-lg font-semibold leading-none">
                รอตรวจสอบ
            </span>
            <span class="text-3xl font-bold leading-none text-warning" style="margin-left: auto;">
                6
            </span>
        </button>

        <!-- แก้ไขใบวางบิล -->
        <button class="w-full flex items-center gap-4 px-5 py-4
           bg-base-100 border border-base-200 rounded-xl
           shadow-sm hover:shadow-md hover:-translate-y-0.5
           transition-all cursor-pointer" onclick="cancel_modal.showModal()">
            <div class="p-3 rounded-xl bg-info/10 border border-info/30">
                <i data-lucide="file-pen" class="w-7 h-7 text-info"></i>
            </div>
            <span class="text-lg font-semibold leading-none">
                แก้ไขใบวางบิล
            </span>
            <span class="text-3xl font-bold leading-none text-info" style="margin-left: auto;">
                0
            </span>
        </button>

        <!-- ตรวจสอบแล้ว -->
        <button class="w-full flex items-center gap-4 px-5 py-4
           bg-base-100 border border-base-200 rounded-xl
           shadow-sm hover:shadow-md hover:-translate-y-0.5
           transition-all cursor-pointer" onclick="cancel_modal.showModal()">
            <div class="p-3 rounded-xl bg-success/10 border border-success/30">
                <i data-lucide="check-circle" class="w-7 h-7 text-success"></i>
            </div>
            <span class="text-lg font-semibold leading-none">
                ตรวจสอบแล้ว
            </span>
            <span class="text-3xl font-bold leading-none text-success" style="margin-left: auto;">
                26
            </span>
        </button>

        <!-- ยกเลิกวางบิล -->
        <button class="w-full flex items-center gap-4 px-5 py-4
           bg-base-100 border border-base-200 rounded-xl
           shadow-sm hover:shadow-md hover:-translate-y-0.5
           transition-all cursor-pointer" onclick="cancel_modal.showModal()">
            <div class="p-3 rounded-xl bg-error/10 border border-error/30 flex items-center justify-center">
                <i data-lucide="x-circle" class="w-7 h-7 text-error "></i>
            </div>
            <span class="text-lg font-semibold leading-none">
                ยกเลิกวางบิล
            </span>
            <span class="text-3xl font-bold leading-none text-error" style="margin-left: auto;">
                12
            </span>
        </button>

    </div>

    <div class="card bg-base-100 shadow-xl w-full overflow-hidden">
        <div class="card-body pt-2">
            <div class="overflow-x-auto space-y-4" x-data="billingTable()" x-init="load(); initFlatpickr()">
                <form @submit.prevent="load()" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <input type="hidden" name="category" value="<?= htmlspecialchars($category) ?>">
                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-semibold">Search</span>
                        </label>
                        <input x-model="search_billing" type="text" class="input input-bordered w-full" />
                    </div>

                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-semibold">Start Date (Billing)</span>
                        </label>
                        <input x-model="start_date" id="start_date_picker" type="text"
                            class="input input-bordered w-full" placeholder="วัน-เดือน-ปี" />
                    </div>

                    <div class="form-control w-full">
                        <label class="label">
                            <span class="label-text font-semibold">End Date (Billing)</span>
                        </label>
                        <input x-model="end_date" id="end_date_picker" type="text" class="input input-bordered w-full"
                            placeholder="วัน-เดือน-ปี" />
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <button type="submit" class="btn bg-color-button hover:bg-color-button-hover text-white">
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
                        <thead class="text-center">
                            <tr>
                                <th class="text-white bg-blue-secondary">No</th>
                                <th class="text-white bg-blue-secondary">Status</th>
                                <th class="text-white bg-blue-secondary">Billing No.</th>
                                <th class="text-white bg-blue-secondary">Billing Date</th>
                                <th class="text-white bg-blue-secondary">Due Date</th>
                                <th class="text-white bg-blue-secondary">Amount</th>
                                <th class="text-white bg-blue-secondary">VAT Amount</th>
                                <th class="text-white bg-blue-secondary">Total Amount</th>
                                <th class="text-white bg-blue-secondary">WTH Cal. Base Amount</th>
                                <th class="text-white bg-blue-secondary">WTH Amount</th>
                                <th class="text-white bg-blue-secondary">Net Amount</th>
                                <th class="text-white bg-blue-secondary">Confirm Payment Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <template x-for="(bill,index) in bills" :key="bill.billing_no">
                                <tr class="hover">

                                    <td x-text="index+1"></td>

                                    <td>
                                        <span class="badge" :class="statusClass(bill.status)"
                                            x-text="statusLabel(bill.status)">
                                        </span>
                                    </td>

                                    <td x-text="bill.billing_no"></td>

                                    <td x-text="formatDate(bill.billing_date)"></td>
                                    <td x-text="formatDate(bill.due_date)"></td>

                                    <td class="text-right" x-text="formatMoney(bill.amount)"></td>
                                    <td class="text-right" x-text="formatMoney(bill.vat_amount)"></td>
                                    <td class="text-right font-medium" x-text="formatMoney(bill.total_amount)"></td>

                                    <td class="text-right" x-text="formatMoney(bill.wth_base)"></td>
                                    <td class="text-right" x-text="formatMoney(bill.wth_amount)"></td>
                                    <td class="text-right font-bold" x-text="formatMoney(bill.net_amount)"></td>

                                    <td class="text-center"
                                        x-text="bill.confirm_date !== '-' ? formatDate(bill.confirm_date) : '-'">
                                    </td>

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
                    id: "#start_date_picker",
                    opts: {
                        locale: "th",
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        allowInput: true,
                        altInputClass: 'input input-bordered w-full'
                    }
                },
                {
                    id: "#end_date_picker",
                    opts: {
                        locale: "th",
                        dateFormat: "Y-m-d",
                        altInput: true,
                        altFormat: "d/m/Y",
                        allowInput: true,
                        altInputClass: 'input input-bordered w-full'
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

        if (window.flatpickr) {
            initFlatpickr();
        } else {
            document.addEventListener("DOMContentLoaded", initFlatpickr);
        }



        function billingTable() {
            return {

                bills: [],
                search_billing: '',
                start_date: '',
                end_date: '',

                async load() {

                    let params = new URLSearchParams({
                        search_billing: this.search_billing,
                        start_date: this.start_date,
                        end_date: this.end_date
                    })

                    let res = await fetch('../api/get-bills.php?' + params)
                    this.bills = await res.json()

                },

                async clear() {
                    this.search_billing = ''
                    this.start_date = ''
                    this.end_date = ''
                    await this.load()
                },

                statusClass(status) {
                    if (status === 'waiting') return 'bg-color-warning text-slate-800 border-none'
                    if (status === 'verified') return 'bg-color-success text-slate-800 border-none'
                    if (status === 'cancelled') return 'bg-color-error text-slate-800 border-none'
                    return 'badge-ghost'
                },

                statusLabel(status) {
                    if (status === 'waiting') return 'รอตรวจสอบ'
                    if (status === 'verified') return 'ตรวจสอบแล้ว'
                    if (status === 'cancelled') return 'ยกเลิก'
                    return status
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
                }

            }
        }
    </script>

</main>

<?php include '../includes/footer.php'; ?>


</body>

</html>