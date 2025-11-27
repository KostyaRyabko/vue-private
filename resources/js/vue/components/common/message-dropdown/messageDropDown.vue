<template>
    <div class="cot-dropdown-message" tabindex="0" @blur="open = closeOnBlur ? false : open"  :class="{ opened: open }">
        <div class="title" :class="{ open: open }" @click="open = !open">
            {{ title }}

            <i class="fas fa-sort-down"></i>
        </div>
        <div class="message">
            {{ message }}
        </div>
    </div>
</template>


<script>
  export default {
    props: {
      title: {
        type: String,
        required: true,
      },
      message: {
        type: String,
        required: true,
      },
      closeOnBlur: {
        type: Boolean,
        default: true,
      },
    },
    data() {
      return {
        open: false,
      };
    },
  };
</script>

<style scoped lang="scss">
    .cot-dropdown-message {
        width: 100%;
        position: relative;
        border-radius: 4px;
        background: #F5F8FA;

        .title {
            display: block;
            width: 100%;
            padding: 8px;
            border: 1px solid #F5F8FA;
            color: #5F656C;
            font-size: 12px;
            font-family: Mulish;
            font-style: normal;
            font-weight: 700;
            line-height: 16px;
            border-radius: 4px;

            .fa-sort-down {
                float: right;
                color: #4A6671;
                transition: rotate 0.5s;
                margin-left: 20px;
                position: relative;
                font-size: 16px;

                &:before {
                    line-height: 14px;
                    height: 20px;
                    display: block;
                }
            }
        }

        .message {
            display: none;
            width: 100%;
            background: #F5F8FA;
            border-radius: 0 0 4px 4px;
            color: #4A6671;
            font-size: 10px;
            font-family: Mulish;
            font-style: normal;
            font-weight: 400;
            line-height: 16px;
            border: 1px solid #CEDADE;
            border-top: 0;
            top: 100%;
            padding: 8px;
            z-index: 2;
        }

        &.opened {
            border-radius: 0px;

            .title {
                border: 1px solid #CEDADE;
                border-radius: 4px 4px 0 0;

                .fa-sort-down {
                    rotate: 180deg;
                }
            }
            .message {
                display: block;
            }
        }

    }
</style>