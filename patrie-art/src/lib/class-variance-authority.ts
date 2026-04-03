import { clsx } from "./clsx"

type ClassProp = string | string[] | undefined

type VariantRecord = Record<string, Record<string, ClassProp>>
type VariantSelection<V extends VariantRecord> = {
  [K in keyof V]?: keyof V[K] | boolean | null | undefined
}

type CVAConfig<V extends VariantRecord> = {
  variants?: V
  defaultVariants?: VariantSelection<V>
  compoundVariants?: Array<VariantSelection<V> & { class?: ClassProp; className?: ClassProp }>
}

function normalize(input: ClassProp) {
  if (!input) return ""
  return Array.isArray(input) ? input.join(" ") : input
}

export function cva<V extends VariantRecord = Record<never, never>>(
  base?: ClassProp,
  config?: CVAConfig<V>
) {
  return (
    props?: VariantSelection<V> & { class?: ClassProp; className?: ClassProp }
  ) => {
    const selections = { ...(config?.defaultVariants ?? {}), ...(props ?? {}) } as VariantSelection<V>

    const variantClasses = Object.entries(config?.variants ?? {}).map(([variantName, values]) => {
      const selected = selections[variantName as keyof V]
      if (selected === undefined || selected === null) return ""
      return normalize((values as Record<string, ClassProp>)[String(selected)])
    })

    const compoundClasses = (config?.compoundVariants ?? [])
      .filter((compound) =>
        Object.entries(compound).every(([key, value]) => {
          if (key === "class" || key === "className") return true
          return (selections as Record<string, unknown>)[key] === value
        })
      )
      .map((compound) => normalize(compound.className ?? compound.class))

    return clsx(
      normalize(base),
      variantClasses,
      compoundClasses,
      normalize(props?.className),
      normalize(props?.class)
    )
  }
}

export type VariantProps<T> = T extends (props?: infer P) => unknown
  ? Omit<NonNullable<P>, "class" | "className">
  : never
