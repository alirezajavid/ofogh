import './install'
import './release'
import { createApp, h } from 'vue'
import { createRouter, createWebHistory, RouterView } from 'vue-router'
import { Quasar, QBtn, QInput, QCheckbox, QLinearProgress, QSpinner, QExpansionItem, QList } from 'quasar'
import lang from 'quasar/lang/fa-IR'
import 'quasar/dist/quasar.rtl.css'
import './style.css'
import { checkRoute } from './availability'
import Teacher from './Teacher.vue'
import Game from './Game.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', component: Teacher },
    { path: '/play/:token/social', component: () => import('./SocialGame.vue'), props: true },
    { path: '/play/:token/punctuation', component: () => import('./PunctuationGame.vue'), props: true },
    { path: '/play/:token/science', component: () => import('./ScienceWorkshop.vue'), props: true },
    { path: '/play/:token/science/electricity', component: () => import('./ElectricityGame.vue'), props: true },
    { path: '/play/:token/science/:kind', component: () => import('./ScienceGame.vue'), props: true },
    { path: '/play/:token/math', component: () => import('./MathWorkshop.vue'), props: true },
    { path: '/play/:token/math/multiplication', component: Game, props: route => ({ token: route.params.token, multiplication: true }) },
    { path: '/play/:token/math/factory', component: () => import('./GuidedLab.vue'), props: route => ({ token: route.params.token, game: 'factory' }) },
    { path: '/play/:token/math/estimate', component: () => import('./GuidedLab.vue'), props: route => ({ token: route.params.token, game: 'estimate' }) },
    { path: '/play/:token/math/columns', component: () => import('./GuidedLab.vue'), props: true },
    { path: '/play/:token/math/division', component: () => import('./MathLab.vue'), props: route => ({ token: route.params.token, division: true }) },
    { path: '/play/:token/math/area', component: () => import('./MathLab.vue'), props: route => ({ token: route.params.token, area: true }) },
    { path: '/play/:token/math/fractions', component: () => import('./MathLab.vue'), props: route => ({ token: route.params.token, division: false }) },
    { path: '/play/:token/lab', redirect: to => ({ path: '/play/' + encodeURIComponent(to.params.token) + '/math/fractions' }) },
    { path: '/play/:token/map', component: () => import('./MapGame.vue'), props: true },
    { path: '/play/:token', component: Game, props: true },
  ],
})
router.beforeEach(checkRoute)
createApp({ render: () => h(RouterView) })
  .use(router)
  .use(Quasar, { lang, components: { QBtn, QInput, QCheckbox, QLinearProgress, QSpinner, QExpansionItem, QList } })
  .mount('#app')
