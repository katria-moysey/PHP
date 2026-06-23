<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const props = defineProps({
    schedule: Object,
    sports:   Array,
    coaches:  Array,
});

const form = useForm({
    sport_id:         props.schedule.sport_id,
    coach_id:         props.schedule.coach_id,
    start_time:       props.schedule.start_time
        ? props.schedule.start_time.slice(0, 16)
        : '',
    duration_minutes: props.schedule.duration_minutes,
    location:         props.schedule.location ?? '',
    max_participants: props.schedule.max_participants,
});

const submit = () => {
    form.put(route('schedules.update', props.schedule.id));
};
</script>

<template>
    <AppLayout>
        <Head title="Редагування тренування" />

        <div class="p-6 max-w-xl">
            <h1 class="text-2xl font-bold mb-6 text-gray-800">
                Редагування тренування
                <span class="text-teal-600">#{{ schedule.id }}</span>
            </h1>

            <form @submit.prevent="submit" class="space-y-4 bg-white p-6 rounded-xl shadow">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Вид спорту *</label>
                    <select v-model="form.sport_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400">
                        <option v-for="s in sports" :key="s.id" :value="s.id">{{ s.name }}</option>
                    </select>
                    <p v-if="form.errors.sport_id" class="text-red-500 text-xs mt-1">{{ form.errors.sport_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Тренер *</label>
                    <select v-model="form.coach_id"
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400">
                        <option v-for="c in coaches" :key="c.id" :value="c.id">{{ c.name }}</option>
                    </select>
                    <p v-if="form.errors.coach_id" class="text-red-500 text-xs mt-1">{{ form.errors.coach_id }}</p>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Час початку *</label>
                    <input v-model="form.start_time" type="datetime-local"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                    <p v-if="form.errors.start_time" class="text-red-500 text-xs mt-1">{{ form.errors.start_time }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Тривалість (хв) *</label>
                        <input v-model="form.duration_minutes" type="number" min="15" max="240"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Макс. учасників *</label>
                        <input v-model="form.max_participants" type="number" min="1" max="100"
                               class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Місце проведення</label>
                    <input v-model="form.location" type="text"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-teal-400" />
                </div>

                <div class="flex gap-3 pt-2">
                    <button type="submit" :disabled="form.processing"
                            class="bg-teal-600 text-white px-6 py-2 rounded-lg hover:bg-teal-700 transition disabled:opacity-50">
                        {{ form.processing ? 'Збереження...' : 'Зберегти зміни' }}
                    </button>
                    <Link :href="route('schedules.show', schedule.id)"
                          class="bg-gray-100 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-200 transition">
                        Скасувати
                    </Link>
                </div>
            </form>
        </div>
    </AppLayout>
</template>
