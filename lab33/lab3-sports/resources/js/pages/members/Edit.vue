<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    member: Object,
    sports: Array,
});

const form = useForm({
    sport_id:  props.member.sport_id,
    name:      props.member.name,
    email:     props.member.email,
    age:       props.member.age ?? '',
    phone:     props.member.phone ?? '',
    is_active: props.member.is_active,
});

const submit = () => {
    form.put(route('members.update', props.member.id));
};
</script>

<template>
    <AppLayout>
        <Head :title="'Редагування: ' + member.name" />

        <div class="p-6 max-w-xl">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">
                Редагування: <span class="text-indigo-600">{{ member.name }}</span>
            </h1>

            <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-xl shadow">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Вид спорту <span class="text-red-500">*</span>
                    </label>
                    <select v-model="form.sport_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
                        <option v-for="s in sports" :key="s.id" :value="s.id">{{ s.name }}</option>
                    </select>
                    <p v-if="form.errors.sport_id" class="text-red-500 text-xs mt-1">{{ form.errors.sport_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Ім'я <span class="text-red-500">*</span>
                    </label>
                    <input v-model="form.name" type="text"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    <p v-if="form.errors.name" class="text-red-500 text-xs mt-1">{{ form.errors.name }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Email <span class="text-red-500">*</span>
                    </label>
                    <input v-model="form.email" type="email"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    <p v-if="form.errors.email" class="text-red-500 text-xs mt-1">{{ form.errors.email }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Вік</label>
                        <input v-model="form.age" type="number" min="6" max="100"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Телефон</label>
                        <input v-model="form.phone" type="text"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400" />
                    </div>
                </div>

                <div class="flex items-center gap-3 p-3 bg-gray-50 rounded-lg">
                    <input v-model="form.is_active" type="checkbox" id="is_active"
                           class="w-4 h-4 text-indigo-600 rounded" />
                    <label for="is_active" class="text-sm font-medium text-gray-700">
                        Активний член клубу
                    </label>
                    <span v-if="!form.is_active" class="text-xs text-red-500">
                        (неактивний — не зможе записатись на тренування)
                    </span>
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing"
                            class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700 transition disabled:opacity-50">
                        {{ form.processing ? 'Збереження...' : 'Зберегти зміни' }}
                    </button>
                    <Link :href="route('members.show', member.id)"
                          class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">
                        Скасувати
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
