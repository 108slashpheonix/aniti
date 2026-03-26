<script setup>
import { Head, useForm, Link } from '@inertiajs/vue3'

const form = useForm({
    first_name: '',
    last_name: '',
    email: '',
    phone: '',
    designation: '',
    department: '',
    role: 'teacher',
    date_of_joining: new Date().toISOString().substring(0, 10),
    date_of_birth: '1990-01-01',
    gender: 'male'
})

const submit = () => {
    form.post(route('hr.staff.store'))
}
</script>

<template>
    <Head title="Staff Onboarding" />

    <div class="min-h-screen bg-slate-50 py-16 px-4 sm:px-6 lg:px-8">
        <div class="max-w-4xl mx-auto">
            
            <div class="mb-12 flex justify-between items-end">
                <div>
                    <Link :href="route('hr.staff.index')" class="text-slate-400 font-bold text-xs uppercase mb-2 block hover:text-indigo-600 transition-colors">&larr; Back to HR Registry</Link>
                    <h1 class="text-5xl font-black text-slate-900 tracking-tighter uppercase italic">Staff Onboarding</h1>
                </div>
                <div class="bg-indigo-600 px-6 py-2 rounded-2xl text-white font-black text-xs uppercase italic tracking-widest shadow-xl shadow-indigo-100">Provisional File</div>
            </div>

            <form @submit.prevent="submit" class="bg-white rounded-[3rem] shadow-2xl p-12 overflow-hidden border border-slate-100">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                    
                    <div class="col-span-2">
                        <h3 class="text-xs font-black text-slate-300 uppercase tracking-widest mb-6 border-b-4 border-slate-50 pb-2 inline-block">Identity Configuration</h3>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">First Name</label>
                        <input v-model="form.first_name" placeholder="John" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Last Name</label>
                        <input v-model="form.last_name" placeholder="Doe" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold" />
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Official Email</label>
                        <input v-model="form.email" type="email" placeholder="john.doe@eduerp.com" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Contact Phone</label>
                        <input v-model="form.phone" type="tel" placeholder="+1 (555) 000-0000" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold" />
                    </div>

                    <div class="col-span-2">
                        <h3 class="text-xs font-black text-slate-300 uppercase tracking-widest mb-6 border-b-4 border-slate-50 pb-2 inline-block mt-8">Employment Structure</h3>
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Designation</label>
                        <input v-model="form.designation" placeholder="Senior Architect, HOD English, Accountant" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold italic" />
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Department</label>
                        <input v-model="form.department" placeholder="Academic / Administration" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-bold italic" />
                    </div>

                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">System Role</label>
                        <select v-model="form.role" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-black italic uppercase text-xs">
                            <option value="teacher">Classroom Teacher</option>
                            <option value="accountant">Financial Accountant</option>
                            <option value="librarian">Information Librarian</option>
                            <option value="admin">HR Admin / Coordinator</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-700 mb-2 uppercase tracking-widest">Date of Joining</label>
                        <input v-model="form.date_of_joining" type="date" class="w-full h-14 px-6 rounded-2xl border-slate-200 focus:ring-4 focus:ring-indigo-50 font-black italic" />
                    </div>

                    <div class="col-span-2 mt-12 flex justify-end">
                        <button type="submit" :disabled="form.processing" class="bg-indigo-600 text-white px-12 py-5 rounded-3xl font-black shadow-2xl shadow-indigo-100 hover:scale-105 transition-all text-xl italic uppercase tracking-tighter">
                            {{ form.processing ? 'Processing File...' : 'Complete Enrollment' }}
                        </button>
                    </div>

                </div>
            </form>
        </div>
    </div>
</template>
