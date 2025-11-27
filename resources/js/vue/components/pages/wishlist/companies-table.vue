<template>
  <table id="crm-desktop-table" class="tablesorter tablesorter-cot d-table mt-4">
    <thead>
    <tr>
      <th data-sorter="false">{{ $t('wishlist.table_col_companies') }}</th>
      <th data-sorter="false" class="pl-3">{{ $t('wishlist.table_col_shared_users') }}</th>
    </tr>
    </thead>
    <tbody class="flex-column">
    <template v-for="company in companies">
      <tr
        class="wishlist-company-row"
        :class="{ 'selected': company.checked || company.checkedCount}"
      >
        <td class="pl-4">
          <div class="d-flex">
            <input
              :id="'companyId-' + company.id"
              type="checkbox"
              class="cot-checkbox large-size"
              :class="{ 'minus': !company.checked && company.checkedCount }"
              :data-id="company.id"
              :checked="company.checked"
              v-on:click="changeCompanyChecked(company)"
            >
            <label :for="'companyId-' + company.id" class="ml-2"></label>
            <span class="ml-3 mr-3 cot-checkbox-label cot-label-mobile" data-name="data-name">{{ company.name }}</span>

            <img v-if="company.contacts.length"
               v-on:click="company.openContacts = !company.openContacts"
               src="/assets/images/heroicons/solid/arrow-down-filled.svg"
               alt=""
               class="heroicon"
               :class="{ 'rotate-img': company.openContacts }"
            >
          </div>
        </td>
        <td class="pl-3">
          <div class="fw-bold">
            <span class="text-success">{{ company.checkedCount }}</span> / {{ company.contacts.length }}
          </div>
        </td>
      </tr>

      <template v-if="company.openContacts">
        <tr
          v-for="contact in company.contacts"
          class="wishlist-company-row"
          :class="{ 'selected': contact.checked }"
        >
          <td class="pl-5">
            <div class="d-flex">
              <input
                :id="'contactId-' + contact.id"
                type="checkbox"
                class="cot-checkbox large-size"
                :data-id="contact.id"
                data-company-id="company.id"
                v-on:click="changeContactChecked(company, contact)"
                :checked="contact.checked"
              >
              <label :for="'contactId-' + contact.id" class="ml-3"></label>
              <span class="ml-3">{{ contact.name }}</span>
            </div>
          </td>
          <td></td>
        </tr>
      </template>
    </template>
    </tbody>
  </table>
</template>

<script>
import axios from "@js/common/axios";

export default {
  name: 'CompaniesTable',
  props: {
    companies: {
      type: Array,
      required: true,
    },
    wishlistCategoryId: {
      type: Number,
      required: false,
    },
  },

  data() {
    return {
      selectedCompany: JSON.parse(localStorage.getItem('selectedCompany')) ?? [],
      selectedContact: JSON.parse(localStorage.getItem('selectedContact')) ?? [],
    }
  },
  mounted() {
    this.checkedSelectedCompanyList();
  },

  methods: {
    checkedSelectedCompanyList() {
      if (this.companies && this.companies.length) {
        this.companies.forEach((company) => {
          const isCompanyChecked = this.selectedCompany.includes(company.id);
          if (company.contacts) {
            company.contacts.forEach((contact) => {
              contact.checked = isCompanyChecked || this.selectedContact.includes(contact.id);
            });
          }

          company.checked = isCompanyChecked;
          company.checkedCount = company.contacts.filter((contact) => contact.checked).length;
        });
      }
    },

    changeContactChecked(company, contact) {
      contact.checked = !contact.checked;

      this.checkCompanyChecked(company);
    },

    changeCompanyChecked(company) {
      company.checked = !company.checked;
      company.contacts.map((contact) => contact.checked = company.checked);

      this.checkCompanyChecked(company);
    },

    checkCompanyChecked(company) {
      const checkedCount = company.contacts.filter((contact) => contact.checked === true).length,
        contactsCount = company.contacts.length;
      company.checkedCount = checkedCount;
      if (contactsCount) {
        company.checked = checkedCount === contactsCount;
      }

      this.checkLocalStorage('selectedCompany', this.selectedCompany, company);
      if (company.contacts) {
        company.contacts.forEach((contact) => {
          this.checkLocalStorage('selectedContact', this.selectedContact, contact);
        });
      }
    },

    checkLocalStorage(storageName, storageList, modal) {
      if (modal.checked && !storageList.includes(modal.id)) {
        storageList.push(modal.id);
        this[storageName] = storageList;
        localStorage.setItem(storageName, JSON.stringify(storageList));
      } else if (!modal.checked && storageList.includes(modal.id)) {
        storageList = storageList.filter((e) => e !== modal.id);
        this[storageName] = storageList;
        localStorage.setItem(storageName, JSON.stringify(storageList));
      }
    },
  },
}
</script>
