<template>
    <div id="relatorioholder">
        <div class="agndvenda">
            <div class="intervdatarelatorio">
                <div class="soft-panel">
                    <span class="field-label"> Seus dados de </span>
                    <input v-model="Relatorio.datas.in" type="date" aria-label="Início" placeholder="inicio" />
                    <span class="field-label"> a </span>
                    <input v-model="Relatorio.datas.fi" type="date" aria-label="Fim" placeholder="fim" />
                </div>
            </div>
            <section class="blockwtitleatable agendsfeitos soft-panel">
                <div class="agndfeitosearch">
                    <h2> Agendamentos feitos por você </h2>
                    <button type="button" @click="Relatorio.setRelAgBeFi()"> Mostrar </button>
                </div>
                <div class="agndfeitotable scroll-brown"> 
                    <div class="reltblcont">
                        <table>
                            <thead>
                                <tr>
                                    <th> Certificado </th>
                                    <th> Versão </th>
                                    <th> Data </th>
                                    <th class="num"> Venda </th>
                                    <th class="num"> Lucro </th>
                                    <th> Pago </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr :class="[rt.pago ? 'underline-green' : rt.venda ? 'underline-orange' : 'underline-red']" v-for="(rt, index) in Relatorio.agndsRealizados" :key="index">
                                    <td> {{ rt.cert }} </td>
                                    <td class="mono"> {{ rt.versao }} </td>
                                    <td class="mono"> {{ rt.data }} </td>
                                    <td class="num mono"> {{ rt.venda }} </td>
                                    <td class="num mono"> {{ rt.lucro }} </td>
                                    <td> <span v-if="rt.pago" class="tag is-on">Pago</span> </td>
                                </tr>
                            </tbody>
                        </table>    
                    </div>
                </div>
            </section>
            <section class="blockwtitleatable pagtorecebido soft-panel">
                <div class="agndfeitosearch">
                    <h2> Histórico dos seus pagamentos </h2>
                    <button type="button" @click="Relatorio.setRelPaFeBe()"> Mostrar </button>
                </div>
                <div class="agndfeitotable scroll-brown"> 
                    <div class="reltblcont">
                        <table>
                            <thead>
                                <tr>
                                    <th> ID </th>
                                    <th> Data </th>
                                    <th class="num"> Valor </th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(rt, index) in Relatorio.pagtosRecebidos" :key="index" class="clickable" @click="Relatorio.setRelAgBeFi(rt.id)">
                                    <td class="mono"> {{ rt.id }} </td>
                                    <td class="mono"> {{ rt.data }} </td>
                                    <td class="num mono"> {{ rt.valor }} </td>
                                </tr>
                            </tbody>
                        </table>    
                    </div>
                </div>
            </section>
        </div>
        <div v-if="Login.verifPerm(4)" class="relgraficoscont scroll-brown">
            <section class="soft-panel bmv">
                <h2> Ações mais executadas </h2>
                <div>
                    <canvas ref="cronoMaisExecutados" aria-label="Gráfico: ações mais executadas" role="img"> </canvas> 
                </div>
            </section>

            <section class="soft-panel bmv">
                <h2> Top 20 certificados mais visualizados </h2>
                <div>
                    <canvas ref="certMaisUsados" aria-label="Gráfico: certificados mais visualizados" role="img"> </canvas> 
                </div>
            </section>
            
            <section class="soft-panel bmv">
                <h2> Top 10 beneficiários com maiores lucros </h2>
                <div>
                    <canvas ref="maioresLucrosBenefs" aria-label="Gráfico: beneficiários com maiores lucros" role="img"> </canvas> 
                </div>
            </section>
        </div>
        <div v-else class="relgraficoscont scroll-brown">
            <div class="soft-panel bmv no-perm"> 
                <h2> Você está sem permissão para ver os relatórios gerais neste momento. </h2>
                <p class="muted"> Peça a um administrador para que você consiga ver. </p>
            </div>
        </div>
    </div>
</template>


<script>
import { Chart, registerables } from "chart.js";
Chart.register(...registerables);
import Relatorio from "../frontend/scripts/Janelas/relatorio/Relatorio";
import Login from "../frontend/scripts/Janelas/login/Login";
import router from "@/router";

export default {
    data() {
        return {
            router,
            Relatorio,
            Login,
        };
    },
    mounted() {
        if (Login.verifPerm(4)){
            Relatorio.startResizeListener();

            Relatorio.iniciarRelCrMaEx(this.$refs.cronoMaisExecutados);
            Relatorio.iniciarRelCeMaUs(this.$refs.certMaisUsados);
            Relatorio.iniciarRelMaLuBe(this.$refs.maioresLucrosBenefs);
        }
    },
    beforeUnmount() {
        Relatorio.stopResizeListener();
        Relatorio.destroyAllRels();
    },
};
</script>

<style>
@import '../../src/frontend/styles/relatorio.css';  /* mainpage */
</style>