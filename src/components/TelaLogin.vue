<template>
    <div id="logincontainer">
        <div class="login-side">
            <form @submit.prevent id="loginform">
                <div class="login-head">
                    <span class="wordmark">Certificados</span>
                    <p> Login </p>
                </div>
                <div class="field">
                    <label for="login-input">Usuário</label>
                    <input id="login-input" v-model="login_" name="login" autocomplete="username" placeholder="digite seu login" required>
                </div>
                <div class="field">
                    <label for="senha-input">Senha</label>
                    <input id="senha-input" v-model="senha_" name="senha" type="password" autocomplete="current-password" placeholder="digite sua senha" required>
                </div>
                <button v-if="!Login.loadingVerificando" type="submit" class="btn-primary" @click="Login.fazerLogin(login_, senha_)"> entrar </button>
                <div v-else class="loading-indicator"> 
                    <div class="spinner"> </div>    
                </div>
            </form>
        </div>
        <div class="login-art" style="background-image: url('/api/imagens/login-wallpaper.jpeg');" aria-hidden="true"></div>
    </div>
</template>

<script>
    import Login from '../frontend/scripts/Janelas/login/Login';

    export default {
        data() {
            return {
                Login,

                login_: "",
                senha_: "",
            }
        }
    }
</script>

<style>
@import '../../src/frontend/styles/login.css';  /* loginpage */
</style>
