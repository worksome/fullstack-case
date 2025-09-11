<template>
  <div class="min-h-screen bg-gray-50 p-6">
    <div class="max-w-7xl mx-auto">
      <!-- Header -->
      <div class="mb-6">
        <h1 class="text-2xl font-semibold text-gray-900">
          {{ totalContacts }} Trusted contacts
        </h1>
      </div>

      <!-- Tab Header -->
      <div class="flex border-b border-gray-200 mb-6">
        <div class="px-4 py-2 border-b-2 border-blue-500 text-blue-600 font-medium">
          Company contacts
        </div>
      </div>


      <!-- Table -->
      <div class="bg-white rounded-lg border border-gray-200 overflow-hidden">
        <table class="w-full">
          <thead class="bg-gray-50">
            <tr>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Name
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                <span class="text-blue-600">Skills added by company</span>
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                Country
              </th>
              <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                City
              </th>
            </tr>
          </thead>
          <tbody class="bg-white divide-y divide-gray-200">
            <tr v-for="contact in contacts" :key="contact.id" class="hover:bg-gray-50">
              <!-- Name & Avatar -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div class="flex items-center">
                  <div class="flex-shrink-0 h-10 w-10">
                    <div class="h-10 w-10 rounded-full bg-blue-500 text-white flex items-center justify-center text-sm font-medium">
                      {{ contact.freelancer.avatar }}
                    </div>
                  </div>
                  <div class="ml-4">
                    <div 
                      class="text-sm font-medium text-gray-900 cursor-pointer hover:text-blue-600 transition-colors"
                      @click="openContactSlider(contact)"
                    >
                      {{ contact.freelancer.name }}
                    </div>
                  </div>
                </div>
              </td>

              <!-- Skills -->
              <td class="px-6 py-4">
                <div class="flex flex-wrap gap-1">
                  <span 
                    v-for="skill in contact.skills" 
                    :key="skill"
                    class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800"
                  >
                    {{ skill }}
                  </span>
                  <span v-if="!contact.skills || contact.skills.length === 0" class="text-sm text-gray-400">-</span>
                </div>
              </td>

              <!-- Country -->
              <td class="px-6 py-4 whitespace-nowrap">
                <div v-if="contact.freelancer.country" class="flex items-center gap-2">
                  <span v-if="contact.freelancer.country === 'United States'" class="text-lg">🇺🇸</span>
                  <span class="text-sm text-gray-900">{{ contact.freelancer.country }}</span>
                </div>
                <span v-else class="text-sm text-gray-400">-</span>
              </td>

              <!-- City -->
              <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                {{ contact.freelancer.city || '-' }}
              </td>
            </tr>
          </tbody>
        </table>

        <!-- Empty State -->
        <div v-if="contacts.length === 0" class="text-center py-12">
          <div class="text-gray-500">No contacts found</div>
        </div>
      </div>
    </div>

    <!-- Contact Slider -->
    <ContactSlider 
      :is-open="isSliderOpen" 
      :contact="selectedContact"
      @close="closeSlider"
    />
  </div>
</template>

<script>
import ContactSlider from './ContactSlider.vue';

export default {
  name: 'TrustedContacts',
  components: {
    ContactSlider
  },
  props: {
    contacts: {
      type: Array,
      default: () => []
    }
  },
  data() {
    return {
      isSliderOpen: false,
      selectedContact: null
    }
  },
  computed: {
    totalContacts() {
      return this.contacts.length;
    }
  },
  methods: {
    openContactSlider(contact) {
      this.selectedContact = contact;
      this.isSliderOpen = true;
    },
    closeSlider() {
      this.isSliderOpen = false;
      this.selectedContact = null;
    }
  }
}
</script>
