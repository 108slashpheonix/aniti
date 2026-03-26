<script setup>
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps(['payslips', 'staffs'])
const form = useForm({
    staff_id: '',
    month: '2026-03',
    gross_salary: 50000,
    deductions: 0,
})

const submit = () => {
    form.post(route('hr.payroll.store'), {
        onSuccess: () => form.reset()
    })
}
</script>

<template>
    <Head title="Payroll Master" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl font-black text-slate-900 mb-10 tracking-tighter uppercase italic">Financial Payroll Hub</h1>

            <!-- Form -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-12 border border-slate-100">
                <h2 class="text-xl font-black text-indigo-700 mb-8 italic tracking-widest uppercase">Generate Payslip</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Employee</label>
                        <select v-model="form.staff_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                            <option value="">Select Staff Member</option>
                            <option v-for="s in staffs" :key="s.id" :value="s.id">{{ s.first_name }} {{ s.last_name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Cycle</label>
                        <input v-model="form.month" type="month" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Gross Amount</label>
                        <input v-model="form.gross_salary" type="number" class="w-full h-14 px-6 rounded-2xl border-slate-200 text-lg font-black text-emerald-600" />
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Total Deductions</label>
                        <input v-model="form.deductions" type="number" class="w-full h-14 px-6 rounded-2xl border-slate-200 text-lg font-black text-rose-500" />
                    </div>
                    <div class="lg:col-span-4 flex justify-end">
                        <button type="submit" class="bg-indigo-600 text-white px-12 py-5 rounded-3xl font-black shadow-2xl shadow-indigo-100 hover:scale-105 transition-all text-xl italic uppercase font-black uppercase italic tracking-widest text-sm">Issue Payslip &rarr;</button>
                    </div>
                </form>
            </div>

            <!-- List -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <div v-for="slip in payslips" :key="slip.id" class="bg-white p-10 rounded-[3rem] shadow-xl border border-slate-100 relative group overflow-hidden">
                    
                    <div class="absolute top-0 right-0 p-8">
                         <div class="w-12 h-12 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center font-black italic shadow-inner">
                            $
                         </div>
                    </div>

                    <div class="mb-10">
                        <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest italic mb-1">Employee Account</div>
                        <h3 class="text-2xl font-black text-slate-800 tracking-tighter">{{ slip.staff?.first_name }} {{ slip.staff?.last_name }}</h3>
                        <p class="text-[10px] font-black text-indigo-400 uppercase tracking-widest">{{ slip.staff?.employee_id }}</p>
                    </div>

                    <div class="flex justify-between items-center mb-10 pt-10 border-t border-slate-50">
                        <div>
                             <div class="text-[8px] font-black text-slate-300 uppercase tracking-widest">Net Salary Disbursed</div>
                             <div class="text-3xl font-black text-slate-900 tracking-tighter italic underline decoration-emerald-400 decoration-4 underline-offset-4">${{ slip.net_salary }}</div>
                        </div>
                        <div class="text-right">
                             <div class="text-[8px] font-black text-slate-300 uppercase tracking-widest">Status</div>
                             <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-lg text-[9px] font-black uppercase tracking-widest">{{ slip.payment_status }}</span>
                        </div>
                    </div>

                    <button class="w-full bg-slate-50 text-slate-800 py-4 rounded-2xl font-black text-xs uppercase tracking-widest hover:bg-slate-900 hover:text-white transition-all">
                        Download PDF Slip
                    </button>
                    
                </div>
            </div>

        </div>
    </div>
</template>
