<template>
  <div class="profile-page">
    <page-header title="My profile" subtitle="Your personal details, contact info and password." />

    <div class="row">
      <div class="col-lg-4">
        <div class="card profile-card">
          <div class="profile-cover" aria-hidden="true"></div>
          <div class="card-body text-center">
            <user-avatar
              :src="auth_info?.image"
              :name="auth_info?.name"
              :size="92"
              class="profile-avatar"
            />
            <h5 class="profile-name">{{ auth_info?.name || "N/A" }}</h5>
            <p class="profile-mail">{{ auth_info?.email || "N/A" }}</p>
            <span v-if="auth_info?.role?.name" class="badge badge-primary">
              <i class="fa-solid fa-user-shield" aria-hidden="true"></i> {{ auth_info.role.name }}
            </span>
          </div>
          <div class="card-footer">
            <div class="kv-list">
              <div class="kv-row">
                <span class="kv-key">Phone</span>
                <span class="kv-value">{{ auth_info?.address?.number || "N/A" }}</span>
              </div>
              <div class="kv-row">
                <span class="kv-key">Address</span>
                <span class="kv-value">{{ auth_info?.address?.address || "N/A" }}</span>
              </div>
            </div>
            <div v-if="socialMediaLinks && socialMediaLinks.length > 0" class="profile-social">
              <a
                v-for="social in socialMediaLinks"
                :key="social.media_name"
                :href="social.media_link"
                target="_blank"
                rel="noopener noreferrer"
                class="btn btn-light btn-sm btn-icon"
                :title="social.media_name"
                :aria-label="social.media_name"
              >
                <i :class="getSocialIcon(social.media_name).replace(/\sbg-\S+/g, '')" aria-hidden="true"></i>
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-8">
        <div class="card">
          <div class="card-header profile-tabs-header">
            <ul class="nav nav-tabs" role="tablist">
              <li class="nav-item">
                <button
                  type="button"
                  role="tab"
                  class="nav-link"
                  :class="{ active: tab == 'edit' }"
                  :aria-selected="tab == 'edit' ? 'true' : 'false'"
                  @click="tab = 'edit'"
                >
                  <i class="fa-regular fa-id-card" aria-hidden="true"></i> Profile details
                </button>
              </li>
              <li class="nav-item">
                <button
                  type="button"
                  role="tab"
                  class="nav-link"
                  :class="{ active: tab == 'change_password' }"
                  :aria-selected="tab == 'change_password' ? 'true' : 'false'"
                  @click="tab = 'change_password'"
                >
                  <i class="fa-solid fa-key" aria-hidden="true"></i> Password
                </button>
              </li>
            </ul>
          </div>
          <div class="card-body">
            <div class="tab-content">
              <div
                v-if="tab == 'edit'"
                :class="tab == 'edit' ? ' active' : ''"
                class="tab-pane active"
                id="profile"
              >
                <form
                  @submit.prevent="UpdateProfileHandler"
                  enctype="multipart/form-data"
                  v-if="auth_info"
                >
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >User Name</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="auth_info.user_name"
                        name="user_name"
                        class="form-control"
                        type="text"
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >First Name</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="auth_info.name"
                        name="name"
                        class="form-control"
                        type="text"
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Last Name</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="auth_info.name"
                        name="name"
                        class="form-control"
                        type="text"
                      />
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Email</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="auth_info.email"
                        name="email"
                        class="form-control"
                        type="email"
                      />
                    </div>
                  </div>

                  <!-- Phone Numbers -->
                  <MultipleInputField
                    label="Phone Numbers"
                    name="phone_numbers"
                    type="phone"
                    placeholder="Enter phone number and press Enter"
                    hint="Enter phone numbers one by one. Supports formats like +1234567890 or 01234567890"
                    v-model="phoneNumbers"
                    serialization="json"
                  />

                  <!-- Social Media Links -->
                  <MultipleInputField
                    label="Social Media"
                    name="social_media"
                    type="social"
                    placeholder="Enter social media URL or handle and press Enter"
                    hint="Enter social media URLs (e.g., https://facebook.com/username) or handles (e.g., @username)"
                    v-model="socialMediaLinks"
                    serialization="json"
                  />

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >State</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="stateValue"
                        name="state"
                        class="form-control"
                        type="text"
                        :placeholder="
                          auth_info.address && auth_info.address.state
                            ? 'State'
                            : 'Enter state'
                        "
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >City</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="cityValue"
                        name="city"
                        class="form-control"
                        type="text"
                        :placeholder="
                          auth_info.address && auth_info.address.city
                            ? 'City'
                            : 'Enter city'
                        "
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Post</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="postValue"
                        name="post"
                        class="form-control"
                        type="text"
                        :placeholder="
                          auth_info.address && auth_info.address.post
                            ? 'Post'
                            : 'Enter post'
                        "
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Country</label
                    >
                    <div class="col-lg-9">
                      <input
                        v-model="countryValue"
                        name="country"
                        class="form-control"
                        type="text"
                        :placeholder="
                          auth_info.address && auth_info.address.country
                            ? 'Country'
                            : 'Enter country'
                        "
                      />
                    </div>
                  </div>

                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Change image</label
                    >
                    <div class="col-lg-9">
                      <input class="form-control" name="image" type="file" />
                      <img
                        v-if="auth_info?.image"
                        class="mt-2"
                        :src="auth_info.image"
                        height="100"
                        width="100"
                        alt=""
                      />
                    </div>
                  </div>

                  <div class="form-group row">
                    <label
                      class="col-lg-3 col-form-label form-control-label"
                    ></label>
                    <div class="col-lg-9">
                      <input
                        type="submit"
                        class="btn btn-primary"
                        value="Save Changes"
                      />
                    </div>
                  </div>
                </form>
              </div>
              <div
                v-if="tab == 'change_password'"
                :class="tab == 'change_password' ? ' active' : ''"
                class="tab-pane"
                id="change_password"
              >
                <form @submit.prevent="ChangePasswordHandler">
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Current password</label
                    >
                    <div class="col-lg-9">
                      <input
                        class="form-control"
                        name="current_password"
                        type="password"
                        value=""
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >New password</label
                    >
                    <div class="col-lg-9">
                      <input
                        class="form-control"
                        name="new_password"
                        type="password"
                        value=""
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label class="col-lg-3 col-form-label form-control-label"
                      >Confirm New password</label
                    >
                    <div class="col-lg-9">
                      <input
                        class="form-control"
                        name="confirm_new_password"
                        type="password"
                        value=""
                      />
                    </div>
                  </div>
                  <div class="form-group row">
                    <label
                      class="col-lg-3 col-form-label form-control-label"
                    ></label>
                    <div class="col-lg-9">
                      <input
                        type="submit"
                        class="btn btn-primary"
                        value="Save Changes"
                      />
                    </div>
                  </div>
                </form>
              </div>
              <div
                v-if="tab == 'message'"
                :class="tab == 'message' ? ' active' : ''"
                class="tab-pane"
                id="message"
              >
                <table class="table table-striped table-active table-bordered">
                  <tr v-for="i in 5" :key="i">
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                    <td>1</td>
                  </tr>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { auth_store } from "../../../../GlobalStore/auth_store";
import { settings_store } from "../store/store";
import { mapState, mapActions } from "pinia";
import MultipleInputField from "../components/MultipleInputField.vue";

export default {
  components: {
    MultipleInputField,
  },

  data: () => ({
    tab: "edit",
    phoneNumbers: [],
    socialMediaLinks: [],
    tempState: "", // for when address is null
    tempCity: "",
    tempPost: "",
    tempCountry: "",
  }),
  created() {
    // Initialize auth_info with default structure if null
    if (!this.auth_info) {
      this.check_is_auth();
    }
  },

  watch: {
    auth_info: {
      handler(newValue) {
        if (newValue && newValue.address) {
          // Initialize phone numbers
          if (newValue.address.phone_number) {
            try {
              const phoneData =
                typeof newValue.address.phone_number === "string"
                  ? JSON.parse(newValue.address.phone_number)
                  : newValue.address.phone_number;
              this.phoneNumbers = Array.isArray(phoneData)
                ? phoneData.filter((phone) => phone)
                : [];
            } catch (error) {
              // If it's not JSON, treat as single phone number
              this.phoneNumbers = newValue.address.phone_number
                ? [newValue.address.phone_number]
                : [];
            }
          }

          // Initialize social media links from social_links array
          if (newValue.social_links && Array.isArray(newValue.social_links)) {
            this.socialMediaLinks = newValue.social_links.map((item) => ({
              media_name: item.media_name,
              media_link: item.link,
            }));
          } else if (newValue.address && newValue.address.social_media) {
            try {
              const socialData =
                typeof newValue.address.social_media === "string"
                  ? JSON.parse(newValue.address.social_media)
                  : newValue.address.social_media;

              // Ensure the data structure matches backend expectations
              if (Array.isArray(socialData)) {
                this.socialMediaLinks = socialData
                  .map((item) => {
                    if (
                      typeof item === "object" &&
                      item.media_name &&
                      (item.media_link || item.link)
                    ) {
                      return {
                        media_name: item.media_name,
                        media_link: item.media_link || item.link,
                      };
                    }
                    return null;
                  })
                  .filter((item) => item !== null);
              } else {
                this.socialMediaLinks = [];
              }
            } catch (error) {
              this.socialMediaLinks = [];
            }
          } else {
            this.socialMediaLinks = [];
          }
        }
      },
      immediate: true,
      deep: true,
    },
  },
  methods: {
    ...mapActions(auth_store, {
      check_is_auth: "check_is_auth",
    }),
    UpdateProfileHandler: async function () {
      if (!this.auth_info) {
        window.s_alert("User information not available", "error");
        return;
      }

      let formData = new FormData(event.target);

      // Add phone numbers and social media as JSON strings
      formData.append("phone_numbers", JSON.stringify(this.phoneNumbers || []));
      formData.append(
        "social_media",
        JSON.stringify(this.socialMediaLinks || [])
      );

      try {
        let response = await axios.post("user-profile-update", formData);
        if (response.data.status == "success") {
          window.s_alert(response.data.message);
          this.check_is_auth();
        } else {
          window.s_alert(response.data.message || "Update failed", "error");
        }
      } catch (error) {
        window.s_alert("Network error occurred", "error");
      }
    },
    ChangePasswordHandler: async function () {
      if (!this.auth_info) {
        window.s_alert("User information not available", "error");
        return;
      }

      try {
        let formData = new FormData(event.target);
        let response = await axios.post("user-change-password", formData);
        if (response.data.status == "success") {
          window.s_alert(response.data.message);
          this.check_is_auth();
        } else {
          window.s_alert(
            response.data.message || "Password change failed",
            "error"
          );
        }
      } catch (error) {
        window.s_alert("Network error occurred", "error");
      }
    },

    getSocialIcon(mediaName) {
      const iconMap = {
        facebook: "fa fa-facebook bg-facebook",
        twitter: "fa fa-twitter bg-twitter",
        instagram: "fa fa-instagram bg-instagram",
        linkedin: "fa fa-linkedin bg-linkedin",
        youtube: "fa fa-youtube bg-youtube",
        tiktok: "fa fa-video-camera bg-dark",
        pinterest: "fa fa-pinterest bg-danger",
        snapchat: "fa fa-snapchat bg-warning",
        whatsapp: "fa fa-whatsapp bg-success",
        telegram: "fa fa-telegram bg-info",
        reddit: "fa fa-reddit bg-danger",
        tumblr: "fa fa-tumblr bg-primary",
        slack: "fa fa-slack bg-success",
        other: "fa fa-globe bg-secondary",
      };
      return iconMap[mediaName] || iconMap.other;
    },
  },
  computed: {
    ...mapState(auth_store, {
      auth_info: "auth_info",
    }),
    stateValue: {
      get() {
        if (this.auth_info && this.auth_info.address) {
          return this.auth_info.address.state || "";
        }
        return this.tempState;
      },
      set(val) {
        if (this.auth_info && this.auth_info.address) {
          this.auth_info.address.state = val;
        } else {
          this.tempState = val;
        }
      },
    },
    cityValue: {
      get() {
        if (this.auth_info && this.auth_info.address) {
          return this.auth_info.address.city || "";
        }
        return this.tempCity;
      },
      set(val) {
        if (this.auth_info && this.auth_info.address) {
          this.auth_info.address.city = val;
        } else {
          this.tempCity = val;
        }
      },
    },
    postValue: {
      get() {
        if (this.auth_info && this.auth_info.address) {
          return this.auth_info.address.post || "";
        }
        return this.tempPost;
      },
      set(val) {
        if (this.auth_info && this.auth_info.address) {
          this.auth_info.address.post = val;
        } else {
          this.tempPost = val;
        }
      },
    },
    countryValue: {
      get() {
        if (this.auth_info && this.auth_info.address) {
          return this.auth_info.address.country || "";
        }
        return this.tempCountry;
      },
      set(val) {
        if (this.auth_info && this.auth_info.address) {
          this.auth_info.address.country = val;
        } else {
          this.tempCountry = val;
        }
      },
    },
  },
};
</script>

<style scoped>
.profile-card {
  overflow: hidden;
}

.profile-cover {
  height: 96px;
  background:
    radial-gradient(120% 140% at 0% 0%, rgb(var(--primary-rgb) / 0.55), transparent 60%),
    radial-gradient(120% 140% at 100% 0%, rgb(var(--violet-rgb) / 0.45), transparent 60%),
    var(--surface-3);
}

.profile-card .card-body {
  padding-top: 0;
}

.profile-avatar {
  margin-top: -46px;
  margin-bottom: 12px;
  box-shadow: 0 0 0 4px var(--surface);
}

.profile-name {
  margin: 0 0 2px;
  font-size: 1.05rem;
}

.profile-mail {
  margin: 0 0 12px;
  font-size: 13px;
  color: var(--text-3);
  word-break: break-all;
}

.profile-social {
  display: flex;
  flex-wrap: wrap;
  gap: 6px;
  margin-top: 12px;
}

.profile-tabs-header {
  min-height: 0;
  padding: 0 12px;
}

.profile-tabs-header .nav-tabs {
  width: 100%;
  margin-bottom: -1px;
  border-bottom: 0;
}

.profile-tabs-header .nav-link {
  padding-top: 16px;
  padding-bottom: 14px;
}
</style>
