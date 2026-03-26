<script setup>
import { ref } from 'vue'
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps(['feeHeads', 'feeStructures', 'grades', 'invoices', 'academicYears'])
const activeTab = ref('heads')

const headForm = useForm({ name: '', type: 'regular' })
const structureForm = useForm({
    grade_id: '',
    fee_head_id: '',
    academic_year_id: props.academicYears[0]?.id || '',
    term: 'annual',
    amount: 0,
    due_date: '',
})

const saveHead = () => headForm.post(route('finance.fees.heads.store'), { onSuccess: () => headForm.reset() })
const saveStructure = () => structureForm.post(route('finance.fees.structures.store'), { onSuccess: () => structureForm.reset() })
</script>

<template>
    <Head title="Financial Controller - Fees" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter uppercase italic">Institutional Treasury</h1>
                    <p class="text-slate-500 mt-2 font-bold uppercase tracking-widest text-xs border-l-4 border-indigo-600 pl-4">Fee Structure and Student Billing Hub</p>
                </div>
                
                <div class="flex gap-4 bg-white p-2 rounded-3xl shadow-xl">
                    <button @click="activeTab = 'heads'" :class="activeTab === 'heads' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all italic">Heads</button>
                    <button @click="activeTab = 'structures'" :class="activeTab === 'structures' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all italic">Grade Levels</button>
                    <button @click="activeTab = 'billing'" :class="activeTab === 'billing' ? 'bg-slate-900 text-white' : 'text-slate-400'" class="px-8 py-3 rounded-2xl font-black text-xs uppercase tracking-widest transition-all italic">Invoices</button>
                </div>
            </div>

            <!-- Tab: Fee Heads -->
            <div v-if="activeTab === 'heads'" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 animate-in fade-in slide-in-from-bottom-4">
                <div class="bg-white p-10 rounded-[3rem] shadow-2xl border-4 border-dashed border-slate-100 flex flex-col justify-center">
                    <h2 class="text-xl font-black mb-6 italic">Define Fee Protocol</h2>
                    <form @submit.prevent="saveHead" class="space-y-6">
                        <input v-model="headForm.name" placeholder="Tuition, Library, etc." class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                        <select v-model="headForm.type" class="w-full h-14 px-6 rounded-2xl border-slate-200 uppercase font-black text-xs italic tracking-widest">
                            <option value="regular">Regular Recurring</option>
                            <option value="one-time">One-Time Admission</option>
                            <option value="optional">Optional/Custom</option>
                        </select>
                        <button type="submit" class="w-full bg-indigo-600 text-white py-5 rounded-2xl font-black uppercase text-xs italic tracking-widest shadow-xl shadow-indigo-100 italic transition-all hover:scale-105">Initialize Head</button>
                    </form>
                </div>

                <div v-for="head in feeHeads" :key="head.id" class="bg-white p-10 rounded-[3rem] shadow-xl border border-slate-100 group transition-all hover:bg-slate-900">
                    <div class="text-[10px] font-black text-slate-300 uppercase tracking-widest mb-1 group-hover:text-indigo-400 italic">Category Protocol</div>
                    <div class="text-3xl font-black text-slate-800 mb-6 group-hover:text-white leading-tight">{{ head.name }}</div>
                    <div class="bg-slate-50 text-slate-400 px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest group-hover:bg-slate-800 group-hover:text-slate-300 inline-block">{{ head.type }}</div>
                </div>
            </div>

            <!-- Tab: Structures -->
            <div v-if="activeTab === 'structures'" class="animate-in fade-in slide-in-from-bottom-4">
                <div class="bg-white rounded-[4rem] shadow-2xl p-12 border-8 border-slate-50 mb-12">
                   <h2 class="text-2xl font-black mb-10 italic">Grade-Wise Allocation Engine</h2>
                   <form @submit.prevent="saveStructure" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Level / Grade</label>
                            <select v-model="structureForm.grade_id" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-bold">
                                <option value="">Select Level</option>
                                <option v-for="g in grades" :key="g.id" :value="g.id">{{ g.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Economic Head</label>
                            <select v-model="structureForm.fee_head_id" class="w-full h-14 px-6 rounded-2xl border-slate-200 font-bold">
                                <option value="">Select Head</option>
                                <option v-for="h in feeHeads" :key="h.id" :value="h.id">{{ h.name }}</option>
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Currency Amount</label>
                            <input v-model="structureForm.amount" type="number" class="w-full h-14 px-6 rounded-2xl border-slate-200 text-xl font-black text-emerald-600" />
                        </div>
                        <div class="lg:col-span-3 flex justify-end gap-4 mt-4">
                            <button type="submit" class="bg-slate-900 text-white px-10 py-5 rounded-3xl font-black uppercase italic text-sm shadow-2xl">Confirm Configuration &rarr;</button>
                        </div>
                   </form>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div v-for="struct in feeStructures" :key="struct.id" class="bg-white p-8 rounded-3xl shadow-xl border border-slate-100 font-black italic">
                        <div class="text-[9px] text-indigo-400 uppercase tracking-widest mb-1">{{ struct.grade?.name }}</div>
                        <div class="text-xl text-slate-800 mb-4">{{ struct.fee_head?.name }}</div>
                        <div class="text-3xl text-slate-900">${{ struct.amount }}</div>
                    </div>
                </div>
            </div>

            <!-- Tab: Billing -->
            <div v-if="activeTab === 'billing'" class="bg-white rounded-[3rem] shadow-xl overflow-hidden animate-in fade-in">
                 <table class="w-full text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400 tracking-widest">Student Subject</th>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400 tracking-widest">Invoice Code</th>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400 tracking-widest">Liability Total</th>
                            <th class="p-8 text-[11px] font-black uppercase text-slate-400 tracking-widest">Status Protocol</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="inv in invoices" :key="inv.id" class="group hover:bg-indigo-50/10">
                            <td class="p-8 font-black text-slate-800 text-lg italic tracking-tighter">{{ inv.student?.first_name }} {{ inv.student?.last_name }}</td>
                            <td class="p-8 text-xs font-black text-indigo-600 tracking-widest">{{ inv.invoice_number }}</td>
                            <td class="p-8 font-black text-xl text-slate-900 italic tracking-tighter">${{ inv.total_amount }}</td>
                            <td class="p-8">
                                <span :class="inv.status === 'unpaid' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'" class="px-5 py-2 rounded-xl text-[9px] font-black uppercase tracking-widest shadow-xl shadow-white ring-4 ring-white">
                                    {{ inv.status }}
                                </span>
                            </td>
                        </tr>
                         <tr v-if="invoices.length === 0">
                            <td colspan="4" class="p-32 text-center text-slate-200 font-black italic text-2xl uppercase tracking-tighter">No generated invoices for current cycle</td>
                        </tr>
                    </tbody>
                 </table>
            </div>

        </div>
    </div>
</template>
