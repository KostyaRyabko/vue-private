import contacts    from './contacts'
import sizes       from './sizes'
import product     from './product'
import dashboard   from './dashboard'
import sites       from './sites'
import archives    from './archives'
import statistic   from './statistic'
import movingTools from './moving-tools'
import profile     from './profile'
import welcome     from './welcome'
import economy     from './economy'

window.cot = window.cot || {};

const api =  window.cot.api = {
  ...contacts,
  ...sizes,
  ...product,
  ...dashboard,
  ...sites,
  ...archives,
  ...statistic,
  ...movingTools,
  ...profile,
  ...welcome,
  ...economy,
}

export default api
