<script setup>
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { ref, watch } from 'vue';

const props = defineProps({
    members: Object,
    filters: Object,
});

const page = usePage();
const search = ref(props.filters?.search ?? '');

// Debounce-пошук: запит надсилається через 400мс після зупинки введення
let searchTimer;
watch(search, (val) => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        router.get(route('members.index'), { search: val }, {
            preserveState: true,
            replace: true,
        });
    }, 400);
});
</script>

<template>
    <AppLayout>
        <Head title="Члени клубу" />

        <div class="p-6 space-y-4">
            <!-- Flash -->
            <div v-if="page.props.flash?.success"
                 class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg">
                {{ page.props.flash.success }}
            </div>

            <div class="flex items-center justify-between">
                <h1 class="text-2xl font-bold text-gray-800">Члени клубу</h1>
                <Link :href="route('members.create')"
                      class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                    + Додати члена
                </Link>
            </div>

            <!-- Пошук з debounce -->
            <input
                v-model="search"
                type="text"
                placeholder="Пошук за ім'ям або email..."
                class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400"
            />

            <!-- Таблиця -->
            <div class="bg-white rounded-xl shadow overflow-hidden">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="p-3 text-left">Ім'я</th>
                            <th class="p-3 text-left">Email</th>
                            <th class="p-3 text-left">Спорт</th>
                            <th class="p-3 text-left">Відвідувань</th>
                            <th class="p-3 text-left">Статус</th>
                            <th class="p-3 text-left">Дії</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr v-for="m in members.data" :key="m.id"
                            class="border-t hover:bg-gray-50 transition">
                            <td class="p-3 font-medium">{{ m.name }}</td>
                            <td class="p-3 text-gray-500">{{ m.email }}</td>
                            <td class="p-3">{{ m.sport?.name ?? '—' }}</td>
                            <td class="p-3 text-center">{{ m.attendances_count }}</td>
                            <td class="p-3">
                                <span :class="[
                                    'px-2 py-0.5 rounded-full text-xs font-semibold',
                                    m.is_active
                                        ? 'bg-green-100 text-green-700'
                                        : 'bg-red-100 text-red-600'
                                ]">
                                    {{ m.is_active ? 'Активний' : 'Неактивний' }}
                                </span>
                            </td>
                            <td class="p-3 flex gap-3">
                                <Link :href="route('members.show', m.id)"
                                      class="text-indigo-600 hover:underline">Деталі</Link>
                                <Link :href="route('members.edit', m.id)"
                                      class="text-yellow-600 hover:underline">Ред.</Link>
                            </td>
                        </tr>
                        <tr v-if="!members.data.length">
                            <td colspan="6" class="p-6 text-center text-gray-400">
                                Нічого не знайдено
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Пагінація -->
            <div class="flex flex-wrap gap-2">
                <Link
                    v-for="link in members.links"
                    :key="link.label"
                    :href="link.url ?? '#'"
                    v-html="link.label"
                    :class="[
                        'px-3 py-1 rounded border text-sm transition',
                        link.active
                            ? 'bg-indigo-600 text-white border-indigo-600'
                            : 'bg-white text-gray-700 border-gray-300 hover:bg-gray-100',
                        !link.url ? 'opacity-40 pointer-events-none' : '',
                    ]"
                />
            </div>
        </div>
    </AppLayout>
</template>
