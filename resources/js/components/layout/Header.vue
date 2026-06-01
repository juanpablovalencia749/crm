<template>
  <header class="border-b border-slate-200 bg-white/90 backdrop-blur-sm">
    <div class="mx-auto flex max-w-full items-center justify-between px-4 py-4 sm:px-6">
      <!-- Brand -->
      <div class="flex items-center gap-3">
        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-slate-900 text-white shadow-sm">
          <LayoutDashboard class="h-5 w-5" />
        </div>

        <div class="leading-tight">
          <h1 class="text-lg font-semibold text-slate-900">Mini CRM</h1>
          <p class="text-xs text-slate-500">Gestión de clientes</p>
        </div>
      </div>

      <!-- User menu -->
      <DropdownMenu>
        <DropdownMenuTrigger asChild>
          <button
            type="button"
            class="inline-flex items-center gap-3 rounded-full border border-slate-200 bg-white px-3 py-2 text-sm font-medium text-slate-800 shadow-sm transition hover:bg-slate-50"
          >
            <Avatar>
              <AvatarFallback>{{ initials }}</AvatarFallback>
            </Avatar>
            <span class="hidden sm:inline">{{ store.user?.name }}</span>
          </button>
        </DropdownMenuTrigger>

        <DropdownMenuContent align="end" side="bottom" class="w-44">
          <div class="px-3 py-2">
            <p class="text-sm font-semibold text-slate-900">{{ store.user?.name }}</p>
            <p class="text-xs text-slate-500">Cuenta CRM</p>
          </div>

          <DropdownMenuSeparator />
          <DropdownMenuItem @click="logout">Salir</DropdownMenuItem>
        </DropdownMenuContent>
      </DropdownMenu>
    </div>
  </header>
</template>

<script setup>
import { computed } from "vue"
import { LayoutDashboard } from '@lucide/vue';
import { useCrmStore } from "../../stores/crm"
import { Avatar, AvatarFallback } from "../ui/avatar"
import {
  DropdownMenu,
  DropdownMenuTrigger,
  DropdownMenuContent,
  DropdownMenuItem,
  DropdownMenuSeparator,
} from "../ui/dropdown-menu"

const store = useCrmStore()

const initials = computed(() => {
  const name = store.user?.name || "Usuario"
  return name
    .split(" ")
    .filter(Boolean)
    .map((part) => part[0])
    .slice(0, 2)
    .join("")
    .toUpperCase()
})

async function logout() {
  const token = document
    .querySelector('meta[name="csrf-token"]')
    ?.getAttribute("content")

  await fetch("/logout", {
    method: "POST",
    credentials: "same-origin",
    headers: {
      "Content-Type": "application/json",
      "X-CSRF-TOKEN": token || "",
    },
  })

  window.location.href = "/login"
}
</script>