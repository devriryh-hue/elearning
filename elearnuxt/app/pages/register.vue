<script setup lang="ts">
import { ref } from 'vue'
import api from '../services/api'

const form = ref({
  name: '',
  email: '',
  password: '',
  password_confirmation: ''
})

const message = ref('')
const errors = ref<any>({})

const register = async () => {
  message.value = ''
  errors.value = {}

  try {
    const response = await api.post('/register', form.value)

    message.value = response.data.message

    form.value = {
      name: '',
      email: '',
      password: '',
      password_confirmation: ''
    }

  } catch (error: any) {

    if (error.response?.status === 422) {
      errors.value = error.response.data.errors
    } else {
      message.value = 'Erreur serveur'
    }

    console.error(error)
  }
}
const showPassword = ref(false)
</script>

<template>
  <div class="bigContainer">
    <div class="container">
      <div class="mydivlogin">
        <div class="mylogin">
          <h1>Inscription</h1>

          <form @submit.prevent="register">

            <div>

              <div class="form-group">
                <label for="name" class="form-label">
                  Nom:
                </label>
              </div>

              <div class="form-group mb-2">

                <input v-model="form.name" type="text" />
              </div>

              <p v-if="errors.name">
                {{ errors.name[0] }}
              </p>
            </div>

            <div>

              <div class="form-group mb-2">
                <label>Email</label>

              </div>
              <div class="form-group mb-2">

                <input v-model="form.email" type="email" />
              </div>

              <p v-if="errors.email">
                {{ errors.email[0] }}
              </p>
            </div>

            <div>

              <div class="form-group mb-2">

                <label>Mot de passe</label>
              </div>
              <div class="form-group mb-2 password-wrapper">
              <div class="inputlogin">
                <!-- <input v-model="form.password" type="password" placeholder="Mot de passe" /> -->
                <input v-model="form.password" :type="showPassword ? 'text' : 'password'" placeholder="Mot de passe" />
                <Icon :name="showPassword ? 'mdi:eye-check' : 'mdi:eye-closed'" @click="showPassword = !showPassword"
                  class="toggle-password" />
              </div>
              <p v-if="errors.password">
                {{ errors.password[0] }}
              </p>
            </div>
             

              
            </div>

            <div>

              <div class="form-group mb-2">

                <label>Confirmation mot de passe</label>
              </div>
              
              <div class="form-group mb-2 password-wrapper">
              <div class="inputlogin">
                <!-- <input v-model="form.password" type="password" placeholder="Mot de passe" /> -->
                <input v-model="form.password_confirmation" :type="showPassword ? 'text' : 'password'" placeholder="Mot de passe" />
                <Icon :name="showPassword ? 'mdi:eye-check' : 'mdi:eye-closed'" @click="showPassword = !showPassword"
                  class="toggle-password" />
              </div>
              <p v-if="errors.password_confirmation">
                {{ errors.password_confirmation[0] }}
              </p>
            </div>
            </div>

            <PersonMybutton type="submit">
              S'inscrire
            </PersonMybutton>

          </form>

          <p>{{ message }}</p>
        </div>

      </div>

    </div>
  </div>

</template>

<style>
.mylogin {
  max-width: 400px;
  margin: 0 auto;
  padding: 20px;
  border: 1px solid #ccc;
  border-radius: 5px;
  box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);

  background: rgb(255, 255, 255, 0.5);
}

.mydivlogin {
  display: flex;
  justify-content: center;
  align-items: center;
  height: 100vh;
}

.password-wrapper {
  position: relative;
}

.toggle-password {
  position: absolute;
  right: 10px;
  top: 50%;
  transform: translateY(-50%);
  cursor: pointer;
}

.bigContainer {
  background-image: url(images/banniere-1.jpg);
}
</style>