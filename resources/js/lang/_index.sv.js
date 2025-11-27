import driver_order   from "./driver-order/sv";
import wishlist       from "./wishlist/sv";
import sign           from "./sign/sv";
import product        from "./product/sv";
import position       from "./position/sv";
import contacts       from "./contacts/sv";
import customer       from "./customer/sv";
import economy        from "./economy/sv";
import dashboard      from "./dashboard/sv";
import notifications  from './notifications/sv';
import statistic      from "./statistic/sv";
import crm            from "./crm/sv";
import cart           from "./cart/sv";
import sizes          from "./sizes/sv";
import moving_tools   from "./moving-tools/sv"
import discardChanges from "./discard-changes/sv";
import sites          from "./sites/sv";
import profile        from "./profile/sv";
import welcome          from "./welcome/sv";

export default {
  common: {
    'empty':              'Tömma',
    'filters':            'Filter',
    'create':             'Skapa',
    'edit':               'Redigera',
    'remove':             'Radera',
    'cancel':             'Avbryt',
    'clear':              'Rensa',
    'apply':              'Sök',
    'create_activity':    'Create activity',
    'sizes':              'Storlek',
    'id':                 'Id',
    'name':               'Namn',
    'email':              'E-post',
    'phone':              'Telefon',
    'phone_number':       'Telefon',
    'type':               'Befattning',
    'primary_contact':    'Primär kontakt',
    'select_type':        'Välj befattning',
    'sites':              'Arbetsplatser',
    'sites_tooltip':      'Primär kontakt på följande arbetsplatser',
    'user_rights':        'Användarrättighet',
    'select_user_rights': 'Välj användarrättighet',
    'actions':            'Åtgärd',
    'show_more':          'Visa mer',
    'restore':            'Återställ',
    'save':               'Spara',
    'per_page_rows':      'Rader',
  },
  driver_order,
  wishlist,
  sign,
  product,
  position,
  contacts,
  customer,
  economy,
  dashboard,
  statistic,
  notifications,
  crm,
  cart,
  sizes,
  moving_tools,
  discardChanges,
  sites,
  profile,
  welcome,
};
