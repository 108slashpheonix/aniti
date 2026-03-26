<script setup>
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps(['expenses', 'expenseTypes'])
const form = useForm({
    expense_type_id: '',
    amount: 0,
    expense_date: new Date().toISOString().substring(0, 10),
    description: '',
    reference_number: '',
})

const typeForm = useForm({ name: '' })

const submit = () => form.post(route('finance.expenses.store'), { onSuccess: () => form.reset() })
const saveType = () => typeForm.post(route('finance.expenses.storeType'), { onSuccess: () => typeForm.reset() })
</script>

<template>
    <Head title="Expense Tracker" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl font-black text-slate-900 mb-12 tracking-tighter uppercase italic">Operational Expenditure</h1>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-12 mb-16">
                <!-- Record Form -->
                <div class="lg:col-span-2 bg-white rounded-[3rem] shadow-2xl p-12 border border-slate-100">
                    <h2 class="text-xl font-black text-indigo-700 mb-8 italic tracking-widest uppercase">Record Outflow</h2>
                    <form @submit.prevent="submit" class="grid grid-cols-2 gap-8">
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Expense Nature</label>
                            <select v-model="form.expense_type_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                                <option value="">Select Category</option>
                                <option v-for="t in expenseTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                            </select>
                        </div>
                        <div class="col-span-2 md:col-span-1">
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Value Incurred</label>
                            <input v-model="form.amount" type="number" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-black text-rose-500 text-xl" />
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Transaction Date</label>
                            <input v-model="form.expense_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Ref / Receipt ID</label>
                            <input v-model="form.reference_number" placeholder="#PAY-001" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                        </div>
                        <div class="col-span-2">
                             <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Details</label>
                             <textarea v-model="form.description" class="w-full h-32 p-6 rounded-2xl border-slate-200" placeholder="Purpose of this expenditure..."></textarea>
                        </div>
                        <div class="col-span-2 flex justify-end">
                            <button type="submit" class="bg-rose-600 text-white px-12 py-5 rounded-3xl font-black uppercase italic tracking-widest shadow-2xl shadow-rose-100">Log Expenditure &rarr;</button>
                        </div>
                    </form>
                </div>

                <!-- Add Type -->
                <div class="bg-slate-900 text-white rounded-[3rem] p-12 shadow-2xl flex flex-col justify-center">
                    <h2 class="text-xl font-black mb-8 italic tracking-widest uppercase">Protocol Categories</h2>
                    <form @submit.prevent="saveType" class="space-y-6">
                        <input v-model="typeForm.name" placeholder="New Category Name" class="w-full h-14 px-6 rounded-2xl bg-slate-800 border-none text-white placeholder-slate-500 font-bold" />
                        <button type="submit" class="w-full bg-white text-slate-900 py-5 rounded-2xl font-black uppercase italic tracking-widest transition-all hover:scale-105">Commit Type</button>
                    </form>
                    <div class="mt-12 space-y-3">
                         <div v-for="t in expenseTypes" :key="t.id" class="text-xs font-black text-slate-500 uppercase tracking-[0.2em] italic flex justify-between border-b border-slate-800 pb-2">
                             <span>{{ t.name }}</span>
                             <span class="text-indigo-400">✓</span>
                         </div>
                    </div>
                </div>
            </div>

            <!-- List -->
            <div class="bg-white rounded-[4rem] shadow-xl overflow-hidden border border-slate-100">
                <table class="w-full text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400">Category</th>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400">Transaction</th>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400">Value</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="ex in expenses" :key="ex.id" class="group transition-all hover:bg-rose-50/5">
                            <td class="p-8">
                                <span class="bg-slate-100 text-slate-500 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest italic">{{ ex.type?.name }}</span>
                            </td>
                            <td class="p-8">
                                <div class="font-black text-slate-700 text-lg italic uppercase tracking-tighter leading-tight">{{ ex.description }}</div>
                                <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mt-1">{{ ex.expense_date }} | {{ ex.reference_number || 'NA' }}</div>
                            </td>
                            <td class="p-8 font-black text-2xl text-rose-600 italic tracking-tighter">-${{ ex.amount }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</template>
