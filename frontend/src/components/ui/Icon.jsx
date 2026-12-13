import {
  Backpack, Bike, Briefcase, Building2, CircleCheck, ClipboardList, FileText, Folder, Gift, Heart, House,
  Landmark, Layers, MapPin, MessageCircle, Package, Phone, Route, Shield, ShoppingBag, Star, Store, Users,
  UtensilsCrossed,
} from 'lucide-react'

// Keep these keys in sync with config/getrider.php → 'icons' in the backend.
const ICONS = {
  utensils: UtensilsCrossed,
  'file-text': FileText,
  folder: Folder,
  package: Package,
  'shopping-bag': ShoppingBag,
  building: Building2,
  bike: Bike,
  phone: Phone,
  message: MessageCircle,
  clipboard: ClipboardList,
  'map-pin': MapPin,
  route: Route,
  'check-circle': CircleCheck,
  layers: Layers,
  bag: Backpack,
  briefcase: Briefcase,
  users: Users,
  gift: Gift,
  store: Store,
  home: House,
  shield: Shield,
  heart: Heart,
  star: Star,
  city: Landmark,
}

export default function Icon({ name, fallback = Package, ...props }) {
  const Component = ICONS[name] || fallback
  return <Component aria-hidden="true" {...props} />
}
