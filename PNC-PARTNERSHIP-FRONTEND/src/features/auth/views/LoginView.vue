<template>
  <div class="min-h-screen w-full flex items-center justify-center bg-page-bg p-6 relative overflow-hidden animate-page-fade-in">
    <!-- Ambient background tint (CSS gradient, no image load) -->
    <div
      class="absolute inset-0 pointer-events-none"
      style="background: radial-gradient(ellipse 80% 60% at 0% 50%, rgba(59, 130, 246, 0.06) 0%, transparent 70%),
                     radial-gradient(ellipse 80% 60% at 100% 50%, rgba(37, 99, 235, 0.04) 0%, transparent 70%),
                     linear-gradient(135deg, #EFF6FF 0%, #F8FAFC 50%, #EFF6FF 100%);"
      aria-hidden="true"
    ></div>

    <div
      class="relative z-10 w-full max-w-[1100px] bg-white/95 rounded-[24px] border border-[rgba(229,231,235,0.6)] shadow-[0_12px_32px_rgba(31,41,55,0.08)] grid grid-cols-2 min-h-[600px] overflow-hidden animate-card-slide-up will-change-[transform,opacity] max-[900px]:grid-cols-1 max-[900px]:max-w-[480px] max-[900px]:min-h-auto"
    >
      <!-- Left Section: Full-bleed image + Brand overlay (static) -->
      <aside class="relative p-[40px_36px] flex flex-col justify-between overflow-hidden max-[900px]:p-[32px_28px_24px] max-[900px]:min-h-[200px] max-[520px]:p-[24px_20px_20px] max-[520px]:min-h-[160px]">
        <!-- Full-bleed background image -->
        <div
          class="absolute inset-0 bg-cover bg-center bg-[#EFF6FF] pointer-events-none"
          :style="{ backgroundImage: `url(${illustration})` }"
          aria-hidden="true"
        ></div>
        <!-- Blue tint overlay -->
        <div
          class="absolute inset-0 pointer-events-none"
          style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.35) 0%, rgba(37, 99, 235, 0.2) 50%, rgba(59, 130, 246, 0.3) 100%);"
          aria-hidden="true"
        ></div>

        <div class="relative z-10 self-start">
          <img :src="logoImage" alt="PNC" class="h-20 w-auto" />
        </div>

        <div class="relative z-10 self-start">
          <p class="m-0 text-xs text-white/70 font-normal tracking-[0.02em]">&copy; 2026 PNC Partnership. All rights reserved.</p>
        </div>
      </aside>

      <!-- Right Section: Animated Form Switcher -->
      <section class="p-[44px_48px] flex items-center justify-center bg-[#FAFBFC] border-l border-[rgba(229,231,235,0.5)] max-[900px]:p-[36px_28px_32px] max-[900px]:border-l-0 max-[900px]:border-t max-[900px]:border-[rgba(229,231,235,0.5)]">
        <div class="w-full max-w-[400px] overflow-hidden">
          <Transition
            :name="slideDirection"
            mode="out-in"
          >
            <!-- Login -->
            <div v-if="currentView === 'login'" key="login" class="w-full">
              <h1 class="m-0 text-[1.75rem] font-bold text-primary-text tracking-[-0.03em] leading-[1.2] max-[520px]:text-[1.45rem]">Welcome Back!</h1>
              <p class="mt-[6px] mb-7 text-sm text-gray-500 font-normal">Sign in to access the PNC Partnership System.</p>
              <LoginForm @switch-to="switchView" />
            </div>

            <!-- Forgot Password -->
            <div v-else-if="currentView === 'forgot'" key="forgot" class="w-full">
              <h1 class="m-0 mb-2 text-[1.6rem] font-bold text-primary-text tracking-[-0.03em] max-[520px]:text-[1.35rem]">Reset Password</h1>
              <p class="m-0 mb-7 text-sm text-gray-500 leading-[1.7]">Enter your registered email address. We'll send you a password reset link.</p>
              <ForgotPasswordForm
                @switch-to="switchView"
                @email-sent="onEmailSent"
              />
            </div>

            <!-- Email Sent Success -->
            <div v-else key="email-sent" class="w-full">
              <EmailSentState
                :email="sentEmail"
                @back-to-login="switchView('login')"
              />
            </div>
          </Transition>
        </div>
      </section>
    </div>
  </div>
</template>

<script setup lang="ts">
import { ref } from 'vue'
import { useRoute } from 'vue-router'
import LoginForm from '../components/LoginForm.vue'
import ForgotPasswordForm from '../components/ForgotPasswordForm.vue'
import EmailSentState from '../components/EmailSentState.vue'
import illustration from '../../../assets/images/login-illustration.png'
import logoImage from '../../../assets/images/pnc-logo.png'

const route = useRoute()

type AuthView = 'login' | 'forgot' | 'email-sent'

const currentView = ref<AuthView>('login')
const sentEmail = ref('')
const slideDirection = ref<'slide-right' | 'slide-left'>('slide-left')

// Support ?mode=forgot query param to start in forgot mode
if (route.query.mode === 'forgot') {
  currentView.value = 'forgot'
  slideDirection.value = 'slide-left'
}

function switchView(view: AuthView) {
  // Determine direction based on current → target
  if (currentView.value === 'login' && view === 'forgot') {
    slideDirection.value = 'slide-left'
  } else if (currentView.value === 'forgot' && view === 'login') {
    slideDirection.value = 'slide-right'
  } else if (currentView.value === 'forgot' && view === 'email-sent') {
    slideDirection.value = 'slide-left'
  } else if (currentView.value === 'email-sent' && view === 'login') {
    slideDirection.value = 'slide-right'
  }
  currentView.value = view
}

function onEmailSent(email: string) {
  sentEmail.value = email
  switchView('email-sent')
}
</script>
