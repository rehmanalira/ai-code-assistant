<script setup>
import { ref } from "vue";
import axios from "axios";

const code = ref("");
const result = ref("");
const loading = ref(false);

const analyze = async () => {
    loading.value = true;
    result.value = "";

    try {
        const res = await axios.post("http://127.0.0.1:8000/api/analyze-code", {
            code: code.value,
        });

        result.value =
            res.data?.choices?.[0]?.message?.content || "No response";
    } catch (e) {
        result.value = "Error connecting to backend";
    } finally {
        loading.value = false;
    }
};
</script>

<template>
    <div class="page">
        <div class="container">
            <h1 class="title">AI Code Assistant</h1>
            <p class="subtitle">Explain • Refactor • Improve code instantly</p>

            <div class="card">
                <textarea
                    v-model="code"
                    placeholder="Paste your code here..."
                    class="editor"
                ></textarea>

                <button class="btn" @click="analyze" :disabled="loading">
                    {{ loading ? "Analyzing..." : "Run AI Analysis" }}
                </button>
            </div>

            <div v-if="result" class="card output">
                <h3>Result</h3>
                <pre>{{ result }}</pre>
            </div>
        </div>
    </div>
</template>

<style scoped>
.page {
    min-height: 100vh;
    background: #0f172a;
    color: #e2e8f0;
    display: flex;
    justify-content: center;
    padding: 40px 20px;
    font-family: system-ui;
}

.container {
    width: 100%;
    max-width: 900px;
}

.title {
    font-size: 32px;
    font-weight: 700;
    text-align: center;
}

.subtitle {
    text-align: center;
    opacity: 0.7;
    margin-bottom: 30px;
}

.card {
    background: #111827;
    padding: 20px;
    border-radius: 12px;
    margin-bottom: 20px;
    border: 1px solid #1f2937;
}

.editor {
    width: 100%;
    height: 220px;
    background: #0b1220;
    color: #e2e8f0;
    border: 1px solid #1f2937;
    border-radius: 8px;
    padding: 12px;
    font-family: monospace;
    outline: none;
}

.btn {
    margin-top: 12px;
    background: #3b82f6;
    color: white;
    padding: 10px 16px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: 600;
}

.btn:disabled {
    opacity: 0.6;
    cursor: not-allowed;
}

.output pre {
    white-space: pre-wrap;
    line-height: 1.5;
}
</style>
