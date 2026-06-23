<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    sports:  Array,
    coaches: Array,
});

const form = useForm({
    sport_id:         '',
    coach_id:         '',
    start_time:       '',
    duration_minutes: 60,
    location:         '',
    max_participants: 20,
});

const submit = () => {
    form.post(route('schedules.store'));
};
</script>

<template>
    <AppLayout>
        <Head title="Нове тренування" />

        <div class="p-6 max-w-xl">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">Нове тренування</h1>

            <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-xl shadow">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Вид спорту <span class="text-red-500">*</span>
                    </label>
                    <select v-model="form.sport_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400">
                        <option value="">— обрати —</option>
                        <option v-for="s in sports" :key="s.id" :value="s.id">{{ s.name }}</option>
                    </select>
                    <p v-if="form.errors.sport_id" class="text-red-500 text-xs mt-1">{{ form.errors.sport_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Тренер <span class="text-red-500">*</span>
                    </label>
                    <select v-model="form.coach_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400">
                        <option value="">— обрати —</option>
                        <option v-for="c in coaches" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>
                    <p v-if="form.errors.coach_id" class="text-red-500 text-xs mt-1">{{ form.errors.coach_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">
                        Час початку <span class="text-red-500">*</span>
                    </label>
                    <input v-model="form.start_time" type="datetime-local"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                    <p v-if="form.errors.start_time" class="text-red-500 text-xs mt-1">{{ form.errors.start_time }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Тривалість (хв) <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.duration_minutes" type="number" min="15" max="240"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                        <p v-if="form.errors.duration_minutes" class="text-red-500 text-xs mt-1">{{ form.errors.duration_minutes }}</p>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">
                            Макс. учасників <span class="text-red-500">*</span>
                        </label>
                        <input v-model="form.max_participants" type="number" min="1" max="100"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                        <p v-if="form.errors.max_participants" class="text-red-500 text-xs mt-1">{{ form.errors.max_participants }}</p>
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Місце проведення</label>
                    <input v-model="form.location" type="text" placeholder="Зал №1, вул. Спортивна 5..."
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                </div>

                <!-- Підказка про перевірку конфліктів -->
                <div class="bg-teal-50 border border-teal-200 rounded-lg p-3 text-xs text-teal-700">
                    ℹ️ Система автоматично перевірить конфлікти у розкладі тренера
                    (ScheduleConflictChecker через Service Container).
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing"
                            class="bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition disabled:opacity-50">
                        {{ form.processing ? 'Збереження...' : 'Зберегти' }}
                    </button>
                    <Link :href="route('schedules.index')"
                          class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">
                        Скасувати
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
