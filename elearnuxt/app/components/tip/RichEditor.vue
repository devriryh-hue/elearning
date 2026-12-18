
<script setup lang="ts">
import { watch } from 'vue'
import { useEditor, EditorContent } from '@tiptap/vue-3'
import StarterKit from '@tiptap/starter-kit'
import { TableKit } from '@tiptap/extension-table'

const props = defineProps({
  modelValue: { type: String, default: '' }
})

const emit = defineEmits(['update:modelValue'])

const escapeHtml = (s: string) =>
  s.replace(/&/g, '&amp;')
   .replace(/</g, '&lt;')
   .replace(/>/g, '&gt;')

// Texte brut -> HTML sûr pour Tiptap
const toEditorHtml = (text: string) => {
  if (!text) return ''

  // Reconnaître également les tableaux HTML
  if (/^\s*<(p|ul|ol|pre|h[1-6]|blockquote|table|div)\b/i.test(text)) {
    return text
  }

  const html = escapeHtml(text)
    .replace(/`([^`]+)`/g, '<code>$1</code>')
    .replace(/\n/g, '<br>')

  return `<p>${html}</p>`
}

const editor = useEditor({
  content: toEditorHtml(props.modelValue),

  extensions: [
    StarterKit,
    TableKit
  ],

  onUpdate({ editor }) {
    emit('update:modelValue', editor.getHTML())
  }
})

watch(
  () => props.modelValue,
  (value) => {
    if (!editor.value) return

    const next = toEditorHtml(value)

    if (editor.value.getHTML() !== next) {
      editor.value.commands.setContent(next, false)
    }
  }
)
</script>

<template>
  <EditorContent :editor="editor" />
</template>

<style scoped>
:deep(.tiptap table) {
  border-collapse: collapse;
  width: 100%;
  table-layout: auto;
  margin: 12px 0;
}

:deep(.tiptap th),
:deep(.tiptap td) {
  border: 1px solid #ccc;
  padding: 8px 12px;
  min-width: 80px;
  vertical-align: top;
}

:deep(.tiptap th) {
  background-color: #f1f1f1;
  font-weight: bold;
}
</style>
