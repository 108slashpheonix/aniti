<script setup>
import { useForm, Head } from '@inertiajs/vue3'
import { ref } from 'vue'

const props = defineProps(['tenants'])
const isCreating = ref(false)

const form = useForm({
    id: '',     // school-slug
    name: '',
    domain: '',  // school1.localhost
    email: '',   // admin email
    password: '',
})

const submit = () => {
    form.post('/admin/tenants', {
        onSuccess: () => {
            isCreating.value = false
            form.reset()
        }
    })
}
</script>

<template>
    <Head title="Super Admin - Manage Tenants" />
    
    <div class="min-h-screen bg-slate-100 p-8">
        <div class="max-w-6xl mx-auto">
            <div class="flex justify-between items-center mb-8">
                <div>
                    <h1 class="text-3xl font-black text-slate-800">EduERP <span class="text-indigo-600">SaaS Hub</span></h1>
                    <p class="text-slate-500">Platform Control Center</p>
                </div>
                <button @click="isCreating = !isCreating" class="bg-indigo-600 text-white px-6 py-3 rounded-xl font-bold hover:shadow-lg transition-all">
                    Register New School
                </button>
            </div>

            <div v-if="isCreating" class="bg-white p-8 rounded-2xl shadow-xl mb-8 border border-slate-200">
                <h2 class="text-xl font-bold mb-6">School Provisioning Form</h2>
                <form @submit.prevent="submit" class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label class="block text-sm font-bold text-slate-700">School Handle (Slug)</label>
                        <input v-model="form.id" placeholder="e.g. greenwood-high" class="mt-1 block w-full rounded-xl border-slate-300 focus:ring-indigo-500" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Official Name</label>
                        <input v-model="form.name" placeholder="Greenwood International School" class="mt-1 block w-full rounded-xl border-slate-300" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Custom Domain / Subdomain</label>
                        <input v-model="form.domain" placeholder="greenwood.localhost" class="mt-1 block w-full rounded-xl border-slate-300" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Admin Email</label>
                        <input v-model="form.email" type="email" class="mt-1 block w-full rounded-xl border-slate-300" required />
                    </div>
                    <div>
                        <label class="block text-sm font-bold text-slate-700">Admin Initial Password</label>
                        <input v-model="form.password" type="password" class="mt-1 block w-full rounded-xl border-slate-300" required />
                    </div>
                    
                    <div class="md:col-span-2 flex justify-end gap-4 mt-4">
                        <button type="button" @click="isCreating = false" class="text-slate-500 font-bold">Cancel</button>
                        <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-xl font-bold" :disabled="form.processing">
                            {{ form.processing ? 'Provisioning Infrastructure...' : 'Launch School Instance' }}
                        </button>
                    </div>
                </form>
            </div>

            <div class="bg-white rounded-2xl shadow-md overflow-hidden">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-100">
                        <tr>
                            <th class="p-4 text-xs font-black uppercase text-slate-500">School</th>
                            <th class="p-4 text-xs font-black uppercase text-slate-500">Domains</th>
                            <th class="p-4 text-xs font-black uppercase text-slate-500">Status</th>
                            <th class="p-4 text-xs font-black uppercase text-slate-500">Created At</th>
                            <th class="p-4 text-xs font-black uppercase text-slate-500">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <tr v-for="tenant in tenants" :key="tenant.id" class="hover:bg-slate-50 transition-colors">
                            <td class="p-4">
                                <div class="font-bold text-slate-800">{{ tenant.name }}</div>
                                <div class="text-xs text-slate-400">ID: {{ tenant.id }}</div>
                            </td>
                            <td class="p-4">
                                <span v-for="domain in tenant.domains" class="text-sm text-indigo-600 font-medium">
                                    {{ domain.domain }}
                                </span>
                            </td>
                            <td class="p-4">
                                <span class="bg-emerald-100 text-emerald-700 px-3 py-1 rounded-full text-xs font-bold uppercase">Active</span>
                            </td>
                            <td class="p-4 text-sm text-slate-500">
                                {{ new Date(tenant.created_at).toLocaleDateString() }}
                            </td>
                            <td class="p-4">
                                <a :href="'http://' + tenant.domains[0]?.domain + ':8001'" target="_blank" class="text-indigo-600 font-bold text-sm">Visit School &rarr;</a>
                            </td>
                        </tr>
                        <tr v-if="tenants.length === 0">
                            <td colspan="5" class="p-8 text-center text-slate-400">No schools provisioned yet.</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</template>
