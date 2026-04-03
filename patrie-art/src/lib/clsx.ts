export type ClassValue =
  | string
  | number
  | boolean
  | null
  | undefined
  | ClassDictionary
  | ClassArray

interface ClassDictionary {
  [key: string]: unknown
}

type ClassArray = ClassValue[]

function toVal(mix: ClassValue): string {
  if (!mix) return ""

  if (typeof mix === "string" || typeof mix === "number") {
    return String(mix)
  }

  if (Array.isArray(mix)) {
    return mix.map(toVal).filter(Boolean).join(" ")
  }

  if (typeof mix === "object") {
    return Object.entries(mix)
      .filter(([, value]) => Boolean(value))
      .map(([key]) => key)
      .join(" ")
  }

  return ""
}

export function clsx(...inputs: ClassValue[]): string {
  return inputs.map(toVal).filter(Boolean).join(" ")
}
