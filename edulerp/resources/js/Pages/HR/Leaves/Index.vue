<script setup>
import { Head, useForm } from '@inertiajs/vue3'

const props = defineProps(['applications', 'leaveTypes', 'staffs'])
const form = useForm({
    staff_id: '',
    leave_type_id: '',
    from_date: '',
    to_date: '',
    reason: '',
})

const approveForm = useForm({})

const submit = () => {
    form.post(route('hr.leaves.store'), {
        onSuccess: () => form.reset()
    })
}

const approve = (id) => {
    approveForm.post(route('hr.leaves.approve', id))
}
</script>

<template>
    <Head title="Staff Leave Hub" />

    <div class="min-h-screen bg-slate-50 p-8">
        <div class="max-w-6xl mx-auto">
            <h1 class="text-4xl font-black text-slate-900 mb-10 tracking-tighter uppercase italic">Leave & Absence Hub</h1>

            <!-- Application Form -->
            <div class="bg-white rounded-[2.5rem] shadow-2xl p-10 mb-12 border border-slate-100">
                <h2 class="text-xl font-black text-indigo-700 mb-8 italic tracking-widest uppercase">Register Absence</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                    <div class="lg:col-span-1">
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Employee</label>
                        <select v-model="form.staff_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                            <option value="">Select Staff</option>
                            <option v-for="s in staffs" :key="s.id" :value="s.id">{{ s.first_name }} {{ s.last_name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Type</label>
                        <select v-model="form.leave_type_id" class="w-full h-14 px-6 rounded-2xl border-slate-200">
                            <option v-for="t in leaveTypes" :key="t.id" :value="t.id">{{ t.name }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">Start</label>
                        <input v-model="form.from_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <div>
                        <label class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2 block">End</label>
                        <input v-model="form.to_date" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <div class="lg:col-span-3">
                        <input v-model="form.reason" placeholder="Reason for leave..." class="w-full h-14 px-6 rounded-2xl border-slate-200" />
                    </div>
                    <button type="submit" class="bg-slate-900 text-white rounded-2xl font-black text-xs uppercase tracking-widest italic py-4">File Application</button>
                </form>
            </div>

            <!-- List -->
            <div class="bg-white rounded-[2.5rem] shadow-xl overflow-hidden border border-slate-100">
                <table class="w-full text-left">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Employee</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Duration</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400">Status</th>
                            <th class="p-6 text-[10px] font-black uppercase text-slate-400 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        <tr v-for="app in applications" :key="app.id" class="group transition-all hover:bg-indigo-50/5">
                            <td class="p-6 font-bold text-slate-800">{{ app.staff?.first_name }} {{ app.staff?.last_name }}</td>
                            <td class="p-6">
                                <span class="font-black text-slate-900">{{ app.number_of_days }} Days</span>
                                <div class="text-[10px] text-slate-400 font-bold uppercase">{{ app.from_date }} &rarr; {{ app.to_date }}</div>
                            </td>
                            <td class="p-6">
                                <span :class="app.status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-emerald-100 text-emerald-700'" class="px-4 py-2 rounded-xl text-[10px] font-black uppercase tracking-widest shadow-sm ring-4 ring-white">
                                    {{ app.status }}
                                </span>
                            </td>
                            <td class="p-6 text-right">
                                <button v-if="app.status === 'pending'" @click="approve(app.id)" class="text-indigo-600 font-black italic text-xs uppercase tracking-widest hover:underline">Approve &rarr;</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
