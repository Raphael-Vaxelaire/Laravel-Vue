<template>
    <MusicLayout>
        <template #title>
            Mes clés API
        </template>

        <template #action>
            <Link
                :href="route('api-keys.create')"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
            >
                Créer une clé API
            </Link>
        </template>

        <template #content>
            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="py-2">Titre</th>
                        <th class="py-2">Clé</th>
                        <th class="py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <tr v-for="apiKey in apiKeys" :key="apiKey.uuid" class="border-b">
                        <td class="py-2">{{ apiKey.name }}</td>
                        <td class="py-2 font-mono text-sm">{{ apiKey.key }}</td>
                        <td class="py-2 flex gap-3">
                            <Link
                                :href="route('api-keys.edit', { apiKey: apiKey.uuid })"
                                class="text-blue-500 hover:text-blue-700 font-bold"
                            >
                                Modifier
                            </Link>
                            <button
                                class="text-red-500 hover:text-red-700 font-bold"
                                @click="destroy(apiKey)"
                            >
                                Supprimer
                            </button>
                        </td>
                    </tr>
                    <tr v-if="apiKeys.length === 0">
                        <td colspan="3" class="py-4 text-gray-500">Aucune clé API pour le moment.</td>
                    </tr>
                </tbody>
            </table>
        </template>
    </MusicLayout>
</template>

<script>
    import MusicLayout from '@/Layouts/MusicLayout.vue';
    import { Link } from '@inertiajs/vue3';

    export default {
        name: 'Index',
        props: {
            apiKeys: Array,
        },
        components: {
            MusicLayout,
            Link,
        },
        methods: {
            destroy(apiKey) {
                if (confirm('Supprimer cette clé API ?')) {
                    this.$inertia.delete(route('api-keys.destroy', { apiKey: apiKey.uuid }));
                }
            }
        }
    }
</script>