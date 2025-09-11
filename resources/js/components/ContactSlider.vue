<template>
  <!-- Invisible overlay for click-outside functionality -->
  <div 
    v-if="isOpen" 
    class="fixed inset-0 z-40"
    @click="closeSlider"
  ></div>

  <!-- Slider Panel -->
  <div 
    :class="[
      'fixed top-0 right-0 h-full w-96 bg-white shadow-2xl z-50 transform transition-transform duration-300 ease-in-out',
      isOpen ? 'translate-x-0' : 'translate-x-full'
    ]"
  >
    <div class="flex flex-col h-full">
      <!-- Header -->
      <div class="flex items-center justify-between p-6 border-b border-gray-200">
        <div class="flex items-center gap-3">
          <div class="h-12 w-12 rounded-full bg-blue-500 text-white flex items-center justify-center text-sm font-medium">
            {{ contact?.freelancer?.avatar || '?' }}
          </div>
          <div>
            <h2 class="text-lg font-semibold text-gray-900">
              {{ contact?.freelancer?.name || 'Unknown Contact' }}
            </h2>
            <div class="flex items-center gap-2">
              <span class="text-sm text-gray-500">🏅 Trusted Contact</span>
            </div>
          </div>
        </div>
        <button 
          @click="closeSlider"
          class="text-gray-400 hover:text-gray-600 p-1"
        >
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
          </svg>
        </button>
      </div>

      <!-- Content -->
      <div class="flex-1 overflow-y-auto">
        <!-- Action Buttons -->
        <div class="p-6 border-b border-gray-200">
          <div class="flex gap-3">
            <button class="flex-1 bg-black text-white px-4 py-2 rounded-lg hover:bg-gray-800 transition-colors">
              Offer job
            </button>
            <button class="flex-1 border border-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-50 transition-colors">
              Message
            </button>
          </div>
        </div>

        <!-- Navigation Tabs -->
        <div class="border-b border-gray-200">
          <div class="flex">
            <button 
              v-for="tab in tabs" 
              :key="tab.id"
              :class="[
                'px-6 py-3 text-sm font-medium border-b-2 transition-colors',
                activeTab === tab.id 
                  ? 'border-blue-500 text-blue-600' 
                  : 'border-transparent text-gray-500 hover:text-gray-700'
              ]"
              @click="activeTab = tab.id"
            >
              {{ tab.name }}
              <span v-if="tab.count !== undefined" class="ml-1 text-gray-400">{{ tab.count }}</span>
            </button>
          </div>
        </div>

        <!-- Tab Content -->
        <div class="p-6">
          <!-- Profile Tab -->
          <div v-if="activeTab === 'profile'">
            <div class="space-y-6">

              <!-- Contact Information -->
              <div>
                <h3 class="font-medium text-gray-900 mb-3">Contact Information</h3>
                <div class="space-y-2 text-sm">
                  <div class="flex justify-between">
                    <span class="text-gray-500">Country:</span>
                    <span class="text-gray-900">{{ contact?.freelancer?.country || 'Not set' }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-500">City:</span>
                    <span class="text-gray-900">{{ contact?.freelancer?.city || 'Not set' }}</span>
                  </div>
                </div>
              </div>

              <!-- Skills -->
              <div v-if="contact?.skills && contact.skills.length > 0">
                <h3 class="font-medium text-gray-900 mb-3">Skills</h3>
                <div class="flex flex-wrap gap-2">
                  <span 
                    v-for="skill in contact.skills" 
                    :key="skill"
                    class="inline-flex items-center px-3 py-1 rounded-full text-sm bg-blue-100 text-blue-800"
                  >
                    {{ skill }}
                  </span>
                </div>
              </div>

              <!-- Description -->
              <div v-if="contact?.freelancer?.description">
                <h3 class="font-medium text-gray-900 mb-3">Description</h3>
                <p class="text-sm text-gray-600">{{ contact.freelancer.description }}</p>
              </div>
            </div>
          </div>

          <!-- Activity Tab -->
          <div v-if="activeTab === 'activity'">
            <div class="text-center py-8 text-gray-500">
              <div class="text-lg mb-2">📝</div>
              <div>No activity yet</div>
            </div>
          </div>

        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ContactSlider',
  props: {
    isOpen: {
      type: Boolean,
      default: false
    },
    contact: {
      type: Object,
      default: null
    }
  },
  emits: ['close'],
  data() {
    return {
      activeTab: 'profile',
      tabs: [
        { id: 'profile', name: 'Profile' },
        { id: 'activity', name: 'Activity' }
      ]
    }
  },
  methods: {
    closeSlider() {
      this.$emit('close');
    }
  },
  watch: {
    isOpen(newVal) {
      if (newVal) {
        document.body.style.overflow = 'hidden';
      } else {
        document.body.style.overflow = '';
      }
    }
  },
  beforeUnmount() {
    document.body.style.overflow = '';
  }
}
</script>
