# The Kind Circle MTÜ 网站完整交付、使用与维护手册

更新日期：2026-11-24（Europe/Tallinn）；首次交付：2026-10-26
适用网站：**https://thekindcircle.ee/**
依据：截至 2026-11-24 的部署记录、实际验收记录和交付源码。本文区分已实现功能、已实测流程和尚待验收的事项。此版整合 Gallery、六人 Our team、KCC 合作方、社交图标、三类线上活动及 Turnstile 防护，取代旧 PDF 的冲突说明。手册是交付时的操作说明，后续后台调整后应同步更新。

## 1. 目前交付了什么

这是一个运行在你现有 Zone 主机上的英／爱沙尼亚语 WordPress 网站。它可以介绍组织、发布线下活动、接收报名和咨询、运营三类线上图片活动，并收集单独同意的邮件订阅。

当前交付的核心包括：

- 英／爱沙尼亚语基础页面，以及随活动或项目自动生成的双语详情页。
- 按现有品牌规范制作的独立主题：配色、字体、Logo、Kindy、真实活动照片。
- 桌面导航、手机折叠菜单、语言切换、页脚联系方式和 Instagram、Facebook、LinkedIn 可点击图标。
- 活动管理与免账号报名；两种语言共享名额和报名记录；Events 正文支持多图 Gallery。
- Activities 左侧为线下活动、右侧为线上活动；首页按线下在上、线上在下展示进行中的活动。
- City Surprise：每期探索任务、公开评论式打卡、私有邮箱和手动获选公告。
- The Sky, The City：长期照片分享项目、先审后公开、分页照片墙和私有邮箱。
- 独立 Our team／Meie meeskond 页面，含六位成员的照片与职责，并展示已提供的语言、寄语和 LinkedIn 链接，可直接编辑。
- 6 类、共 12 个双语咨询表单，私有后台留存及人工跟进状态。
- 邮件订阅入口、单独同意、二次确认配置及双语服务页面。
- 隐私说明、无障碍说明、基础搜索引擎支持、HTTPS 和更新设置。
- 自定义主题与站点工具的源码及安装包、上线快照和本手册。

**当前站点没有在线收款、商品结账、会员中心或完整 CRM。** 表单提交之后，需要组织管理员继续回复和处理。邮件相关配置已完成，但实际收件箱送达及确认／退订全流程还有验收项，见第 13 节。

## 2. 登录与后台入口

| 入口 | 地址／路径 | 用途 |
|---|---|---|
| 网站 | https://thekindcircle.ee/ | 对外访问 |
| 英文首页 | https://thekindcircle.ee/en/ | English |
| 爱沙尼亚语首页 | https://thekindcircle.ee/et/ | Eesti |
| WordPress 后台 | https://thekindcircle.ee/wp-admin/ | 编辑与管理 |
| Zone 登录 WordPress | Zone → Web applications → My installs → WordPress → Login | 通过现有 Zone 登录机制进入后台 |
| 日常工作总入口 | WordPress → Tools → TKC Website | 双语页面 Edit／View 链接及近期咨询跟进 |

后台账号由组织负责人保管。优先使用 Zone 的 Login 入口。需要修改密码时由账号持有人完成，不要把用户名、密码或恢复资料发布到公开交接文档。

### 后台菜单对照

| 后台名称 | 管理什么 | 什么时候用 |
|---|---|---|
| Pages | 页面内容 | 改文案、图片、按钮、资源列表、组织介绍 |
| Media | 图片与媒体文件 | 上传新图片、维护替代文字 |
| Events | 活动、时间和报名 | 新活动、名额、票种、报名开关 |
| Events → Bookings | 活动报名记录 | 看名单、核实名额、处理取消、导出邮箱发提醒 |
| City Surprise → Check-ins | 城市探索任务及投稿 | 查看私有邮箱、管理公开打卡和获选者 |
| Online projects → Submissions | The Sky, The City 及图片投稿 | 修改项目介绍、控制状态、审核照片 |
| Comments | City Surprise 的公开打卡 | 隐藏、恢复或撤下公开内容 |
| Contact → Contact Forms | 表单结构和邮件模板 | 改字段、收件人、提示及回执 |
| Flamingo → Inbound Messages | 表单提交记录 | 阅读咨询、志愿者和支持申请 |
| Tools → TKC Website | 页面快捷入口与跟进状态 | 日常运营最常用的入口 |
| Newsletter | 邮件订阅与邮件制作 | 查看订阅者、准备及发送邮件 |
| Appearance → Menus | 双语导航菜单 | 增删导航链接、调整顺序 |
| Languages | Polylang 语言与页面关联 | 新增页面时关联翻译，通常不改全局设置 |
| Plugins | 插件 | 更新与排查依赖 |
| Appearance → Editor | 站点模板和样式编辑器 | 涉及全站结构，建议由维护人员操作 |

## 3. 全部页面与各自用途

以下列出主要双语页面及业务入口。新增 Events、City Surprise 或 Online projects 后，还会自动生成对应详情页；不要用固定页面数量判断是否齐全。订阅、隐私和辅助页面可从页脚或流程中进入。

| 页面 | 已有内容／功能 | 日后主要维护事项 |
|---|---|---|
| Home／Avaleht | 组织定位、主视觉、近期活动、参与方式、支持入口、合作介绍、Kindy、订阅 | 主宣传内容与照片；线下活动由 Events 生成，线上活动由统一列表生成 |
| Activities／Tegevused | 左侧 In-Person，右侧 Online；各自按进行中／历史分类 | 线下在 Events；City Surprise 在同名后台；天空照片项目在 Online projects |
| About us／Meist | 组织故事、使命、参与理念、Kindy | Pages 可视化维护 |
| Our team／Meie meeskond | 团队成员照片、姓名、职责和 LinkedIn | Pages 可视化维护；见第 4.5 节 |
| Get involved／Löö kaasa | 志愿者岗位说明、参与方式、申请表 | 岗位是否开放、职责、语言要求、申请后续 |
| Support us／Toeta meid | 物资捐赠、资金支持、周边商品询问 | 可接受物资、支持方式、商品情况；目前均需人工确认 |
| Partnerships／Koostöö | 合作方式、Chamber Teahouse 介绍及合作表单 | 合作内容、展示素材、新伙伴介绍 |
| Community resources／Kogukonna ressursid | 语言、融入、图书馆、就业、志愿活动等外部链接 | 检查链接、增加或移除资源 |
| Contact／Kontakt | 公共邮箱、组织信息、联系表单 | 联系方式、咨询分类及回复 |
| Newsletter／Uudiskiri | 订阅说明及表单 | 说明、订阅入口、邮件计划 |
| Registration received／Registreerimine vastu võetud | 报名成功后的说明、取消或询问联系方式 | 文字说明；实际报名状态仍以 Bookings 为准 |
| Accessibility／Ligipääsetavus | 网站使用与活动参与的无障碍说明 | 联系方式、实际支持方式、问题反馈 |
| Privacy & cookies／Privaatsus ja küpsised | 网站数据用途、服务商、保存期限、权利及 Cookies 说明 | 功能或服务商变化后同步修改 |
| Tea, Books & Connections | 首场茶馆活动的双语详细介绍 | 日期、议程、地点、报名链接和参与条件 |
| Newsletter preferences／Uudiskirja eelistused | 订阅确认、偏好及退订等系统流程的承载页面 | 保留 Newsletter 短代码和系统设置关联 |
| City Surprise 每期详情 | 线索、手势、截止、投稿和公开打卡 | 自动从 City Surprise 读取，不在 Pages 重复维护 |
| The Sky, The City | 项目介绍、公开照片墙、投稿表单 | Online projects 维护，见第 16 节 |

### 志愿者页面的四类岗位

- **Local community liaison**：社区联系、场地和资源调研、机构关系。
- **Event planning and delivery**：活动筹划、准备、参与者沟通和现场工作。
- **Social media and communications**：社交媒体、活动宣传和文字内容。
- **Creative and materials support**：摄影、视频、设计、海报和活动材料。

申请表另外允许选择 Another idea。当前页面有职责和要求说明，但没有岗位数据库、自动录取或自动发放证明。申请人可通过邮箱补充英文 CV 和作品集；网站表单没有文件上传字段。

## 4. 如何修改页面、双语内容与设计

### 4.1 修改现有页面

1. 登录后台，打开 **Tools → TKC Website**。
2. 找到页面所在行，点击对应语言的 **Edit**。
3. 在 WordPress 区块编辑器里修改文字、图片或按钮。
4. 先预览，再点击保存／更新；按钮名称以当前 WordPress 界面为准。
5. 打开公开页面确认实际效果。
6. 修改另一种语言的对应页面，再检查手机显示和按钮去向。

页面使用 WordPress 原生区块。文案、段落、图片和大部分按钮可在 Pages 修改；活动列表、表单、导航等动态区域由短代码或主题生成，在页面里不能直接编辑其内部内容。

**已有公开页面尽量直接编辑，不要删除后重建。** 页眉、页脚、表单和自定义映射使用已有页面 ID；即便新页面标题相同，也不会自动继承旧页面的所有关联。

### 4.2 两种语言如何工作

- `/en/` 与 `/et/` 是两个语言入口；EN／ET 会尽量切换到当前页面的对应翻译。
- 双语内容是两份关联页面，**修改英文不会自动翻译或同步爱沙尼亚语文案**。
- 新建普通页面时，在 Languages／语言面板中设置语言，并建立与另一版本的翻译关联。
- 两种语言的活动展示页共用报名数据；这不等于所有活动描述都会自动翻译。爱沙尼亚语标题和说明要手动填写。
- 目前没有中文或俄语网站版本，也没有自动翻译工作流。

### 4.3 修改菜单

在 **Appearance → Menus** 分别维护 **TKC EN** 和 **TKC ET**。当前英文导航顺序为 Home、Activities、Get involved、Partner、Support us、Contact、About us、Our team、Resource；ET 保持对应顺序。添加对应语言的页面、调整顺序、保存，然后检查桌面导航和手机 Menu／Menüü。

修改页面正文不一定需要改菜单；新页面也不会因为发布就自动进入导航。不要只添加英文菜单却忘记爱沙尼亚语菜单。

### 4.4 图片、Logo、Kindy 和品牌样式

当前使用品牌色 `#AFC3E3`、`#F7EDE0`、`#455C50`、`#172D4D`、`#C4B0D5`，标题字体为 Montserrat，正文字体为 Open Sans。字体本地托管。

普通正文图片可以在 Media 上传后到对应页面替换，填写说明性的替代文字，并同时检查双语页面。建议先压缩大图，保持合适比例；海报中的重要信息应同时以网页文字呈现。

**2026-10-28 已增加 Website content／网站内容后台入口。** 页眉 Logo、品牌名称、标语、公共邮箱、地点、注册号、Instagram／Facebook／LinkedIn 链接、双语页脚介绍和标题均可直接填写保存；Logo 可从媒体库选择。Kindy 和其他正文图片直接在对应 Pages 的图片／画廊区块更换。页脚两栏链接在 Appearance → Menus 的 TKC Footer 1／2 EN／ET 菜单维护。页面搜索摘要也已在页面设置中提供文本输入框。

### 4.5 Our team：维护独立团队页面

团队已从 About us 移至独立页面，导航位于 About us 后、Resource 前。英文为 Our team（页面 364），爱沙尼亚语为 Meie meeskond（页面 365）；两页已建立语言关联。

当前桌面布局每行两人：第一行 Shuang Qi (Emma)、Lanxiang Zhang (Alex)；第二行 Katariina、Birgit；第三行 Triinu、Ke Wang。页面顶部保留团队介绍。个人资料只填写已提供的内容，不为缺少资料的成员编造寄语、语言或链接。Triinu 仅显示此姓名，不带原括号别名。

1. Pages → Our team → Edit，或登录后在团队页点击 Edit Page。
2. 打开 Document Overview／列表视图，展开 Columns 和成员 Group。照片用 Image，姓名用 Heading，头衔、Languages／Keeled、个人寄语及链接用 Paragraph；顺序为头衔 → 工作语言 → 个人寄语 → LinkedIn，均可直接可视化编辑。
3. 换照片：选择 Image → Replace → Media Library／Upload。当前照片保留原图，以 4:5 框裁切显示；换图后检查人脸位置。需要改变固定的显示裁切规则时由技术人员调整样式。
4. 改 LinkedIn：选中链接文字，点击链接工具，修改地址并确认。不要只改显示文字而未改地址。
5. 增加成员：在列表视图复制一组两列 Columns 作为下一行，再替换成员资料。每个 Columns 保持两列，不要把第三个 Column 塞进同一行；人数为奇数时第二列可暂留空，手机仍逐人显示。删除复制来的旧链接与未提供的信息。
6. Save 后检查公开页面。再到 Pages → Meie meeskond 更新对应资料；两种语言不会自动翻译。

这是 WordPress 原生区块页面，无需编辑 HTML。电脑显示两列，手机显示一列；About us 已移除旧的空白团队栏目。


## 5. 活动发布、名额和报名

### 5.1 当前实现方式

活动的日期、时间和报名记录在 **Events Manager** 中管理。TKC 站点工具为新活动生成英／爱沙尼亚语展示页面，两种语言都指向同一个报名记录。

因此，一个总名额 15 人的活动，不会因为有两个语言页面而变成 30 人。首页线下默认显示最多 3 个未来活动，Activities 未来活动默认最多 12 个；可在相应 Pages 的 Activity list settings 修改。未来线下活动列表没有自定义筛选或分页。历史线下活动默认每页 6 项并自动分页。线上列表独立维护，见第 15、16 节。

列表能够显示：活动日期、时间、地点、活动语言、图片（如有设置），以及开放报名、满员、关闭或外部报名状态。没有未来活动时显示相应提示。

首页、Activities 和活动详情的剩余名额来自 Events Manager，按报名及预留规则计算；刷新页面取得最新结果。不要在正文手填人数。容量和票种在 Events 设置，提示文字可在 Website content 的 Remaining places label 修改；外部报名与已结束活动不显示本站剩余数。

### 5.2 创建一个自办免费活动

1. 打开 **Events → Add New Event**。
2. 填写英文标题和正文、开始／结束日期与时间；当前全站时区为 **Europe/Tallinn**。
3. 设置实际地点；在 **TKC bilingual event details** 面板填写公开地点文字。
4. 填写 **Estonian title** 和 **Estonian description**。
5. 填写 **Activity language**。这是活动现场使用的语言，不是网页语言。
6. 可设置 Featured image；不设置时卡片可能没有图片。
7. 开启 **Enable registration**，配置免费票种、总名额及每次报名最多人数，并检查报名开放／截止时间。
8. 对于站内报名，保持 **External registration URL** 为空。
9. 先预览内容，再发布；确认两种语言详情页、首页和活动列表都正确。
10. 第一次使用某种新票种或规则时，用测试邮箱走一次完整报名，并在 Bookings 核实记录和名额。

访客报名表收集姓名、邮箱和选填 Comment，已去掉 Phone。登录用户可能使用现有账户资料；核对访客流程时用未登录窗口检查。当前配置允许访客不创建 WordPress 账号就报名，并采用自动确认设置；不是每份报名都等待管理员审批。票种、人数和截止设置仍会影响是否可报。不要用“访客看到成功说明页”代替后台报名状态核实。

### 5.3 查看名单、取消与现场使用

进入 **Events → Bookings**，点击活动名称后查看报名人、人数和状态。只统计有效报名时选择 Confirmed，并结合每份报名的 Spaces 人数核实名额。一份报名可以占多个名额，但只提供一个报名联系邮箱。已核实后台有导出入口且可加入 E-mail 列；取消后的实际名额释放和所有通知分支仍需按实际使用流程验收。

参加者需要取消时，当前页面引导其联系 **info@thekindcircle.ee**。管理员核实后在 Bookings 处理，并检查名额是否释放。没有单独建设访客自助取消中心、二维码签到或短信提醒；这些不能按已完成使用。

活动改期或取消后，既要更新公开信息，也要人工通知已经报名的人；仅在页面修改日期，不代表所有人都会自动收到改期通知。

### 5.4 下架活动与活动结束后的处理

已增加发布状态同步：活动转为草稿或进入回收站时，关联展示页面也转为草稿，不再公开。正常发布的新活动页面由同一活动继续维护。

活动自然结束后会退出“未来活动”列表，自动进入 Past activities 历史归档。保留发布状态即可；详情页显示已结束并停止显示报名表。可在 Events 编辑回顾；需要撤下时转为草稿／回收站。

### 5.5 外部平台报名

填写 **External registration URL** 后，生成的活动详情页可以提供外部报名按钮。应关闭不需要的本站报名，避免两套报名产生混淆。

外部报名人数不会自动同步到 WordPress，也不会自动控制本站的剩余名额。外部取消、收费及报名确认由对方平台处理。

### 5.6 首场茶馆活动也统一在 Events 维护

**2026-10-27 已取消首场活动的特殊处理。** Tea, Books & Connections 的英文和爱沙尼亚语页面现在与其他活动一样，直接读取 Events 中的数据。

日后只需要打开 **Events → Tea, Books & Connections**：

- 主标题及正文编辑器管理英文内容；图片可以通过 Add Media 插入正文，Featured image 管理活动封面。
- 在 **TKC bilingual event details** 填写 Estonian title、Estonian description、Venue / address 和 Activity language。
- 在 When 和 Bookings/Registration 中维护时间、名额、票种及报名规则。
- 点击 **Update** 后，刷新公开页面查看结果；不需要另去 Pages 复制正文。
- 两种语言仍需分别填写文字，不自动翻译；日期和报名名额共享。
- 原有 `/en/tea-books-connections/` 与 `/et/tea-books-connections-et/` 链接保持不变，旧页面正文保留了变更前备份。

目前你已在 Events 设置现场语言为 English，并开启站内免费报名，票种可用名额为 15。保持外部报名 URL 为空时，详情页显示本站报名表；因此“取得茶馆外部报名链接”不再是当前报名方式的阻塞项。以后若切换到外部报名，再填写对应 URL，并重新核对公开说明及报名责任。

本次没有新建真实报名记录。双语内容更新已通过一次可恢复的标点保存测试，并还原为你的正文。每周六的说明仍不等于已经生成全部重复场次。

### 5.7 历史活动自动归档与分页

Past activities 通过 `[tkc_past_activities]` 动态读取 Events，不再使用固定卡片。结束时间已过去、仍处于发布状态且未取消的活动会自动出现，按结束时间从近到远排序，默认每页 6 项，可在 Website content 设置 1–24 项；超过设定数量显示页码及上一页／下一页。无需编辑 Pages 或短代码。

在 Events 修改标题、正文、摘要、特色图片和日期，点击 Update，即可维护列表和双语详情。英文使用主编辑器，爱沙尼亚语使用 TKC bilingual event details 面板。历史活动不再显示报名表。

原有三项已迁入：Coffee（2026-10-17 14:00）、户外活动（2026-10-03）、Dumplings（2023-09-17）。户外只保留一条，描述说明曾组织多次，以最近一次日期排序。没有编造历史活动结束时刻；仅知日期的活动显示日期，Coffee 只显示已知开始时间。

历史记录可在 TKC recap date display 面板选择只显示日期、开始时间或完整时间。实际时间字段仍决定何时归档。草稿、回收站或取消的活动不出现在归档。

### 5.8 活动正文多图 Gallery

Featured image 是活动封面；正文中还可以放多个相册，用于活动照片、价目表或回顾图片。茶会原有两张价目表已改成 Gallery。

1. Events → 打开活动，在正文中把光标放到希望展示相册的位置。
2. Add Media → Create Gallery，上传或勾选多张图片，点击 Create a new gallery。
3. 拖动排序，可填写各图片说明；建议 Columns 选 2，支持 1-3 列。
4. 点击 Insert gallery，再点击活动右侧 Update。
5. 修改已有相册时，在 Visual 模式选中相册，进入编辑窗口增删、排序；先 Update gallery，再 Update 活动。
6. 英文和 Estonian description 分别插入相册，可复用同一批媒体图片，不需要重复上传。

前台按原比例完整显示较大图片；窄屏自动一列。点击可放大、左右切换，方向键切换，Escape 关闭；Open original image 可查看原图细节。手机支持滑动切换，实体手机手势尚未实机验收。低清原图不会因放大自动变清晰。


### 5.9 给已报名的人群发活动提醒

当前推荐使用报名名单导出后，通过组织邮箱 BCC／密送发送。尚未建立自动定时活动提醒。

1. Events → Bookings → 点击对应活动。
2. 选择 Confirmed 并 Filter，排除已取消、拒绝的报名。
3. 点击 Export these bookings.，在导出窗口把 E-mail 加入 Columns to export；建议保留 Name、Spaces 和 Status。
4. 点击 Export，打开表格，复制报名邮箱并去重。导出针对当前筛选的全部分页，不只是屏幕当前页。
5. 登录组织邮箱，收件人填写组织自己的邮箱；参与者邮箱全部放 BCC／密送，彼此看不到地址。
6. 填写活动名称、塔林当地时间、地点、需携带物品和取消联系方法，核对后发送。

提醒发送给报名时填写的联系邮箱；两人共同报名不会自动产生两个邮箱。活动改期、取消也需主动通知，更新网页本身不会保证通知到所有报名人。活动提醒与 Newsletter 订阅名单分开管理，不要把全部报名邮箱自动加入宣传订阅。

## 6. 六类咨询表单及人工处理流程

| 类型 | 页面 | 收集的信息 | 管理员后续要做什么 |
|---|---|---|---|
| 一般咨询 | Contact | 姓名、邮箱、主题、消息、隐私确认 | 回复问题或分配负责人 |
| 志愿者申请 | Get involved | 姓名、邮箱、感兴趣的岗位、介绍、隐私确认 | 联系申请人、确认任务和时间；需要时索取 CV |
| 物资捐赠 | Support us | 姓名、邮箱、消息、隐私确认 | 确认可接收品类、状态及交接安排 |
| 资金支持 | Support us | 姓名、邮箱、消息、隐私确认 | 人工说明用途和支持方式 |
| 周边商品 | Support us | 姓名、邮箱、消息、隐私确认 | 确认商品、价格、库存及交付方式 |
| 合作咨询 | Partnerships | 姓名、邮箱、可选机构名称、消息、隐私确认 | 沟通合作内容与执行安排 |

此处是六类咨询，各有 EN／ET 两份，合计 12 份咨询表单；另外还有 City Surprise、The Sky, The City 等专用表单，不应混为同一业务流程。消息正文有长度限制，必填字段和邮箱格式会验证；设置了本地蜜罐字段拦截部分机器人提交。蜜罐并不代表能阻止所有垃圾信息。

### 6.1 一条咨询表单提交之后会发生什么

- 网站验证输入，并显示成功或错误提示。
- **Flamingo → Inbound Messages** 保存私有记录。
- 已配置通知发往 **info@thekindcircle.ee**，Reply-To 为提交人的邮箱。
- 已配置向提交人发送回执；回执仅表示收到消息，不代表批准志愿者、接受捐赠或达成合作。
- 管理员阅读、回复，并人工更新跟进状态。

以上通知和回执适用于本节咨询表单。City Surprise、The Sky, The City 与 My Pet Family 保存投稿但不发这些邮件。邮件发送接口接受请求，不等于已确认邮件进入收件箱。因此日常应同时看 Flamingo，不能只等邮件通知。

### 6.2 如何跟进一条申请

1. 打开 **Tools → TKC Website**，找到 **Recent enquiries and applications**。
2. 点击消息标题查看 Flamingo 完整记录。
3. 在自己的组织邮箱中回复对方。
4. 回到跟进表，选择状态并点击 **Save**。

状态为：**New 新收到、Reviewing 处理中、Contacted 已联系、Closed 已结束**。这些状态不会自动发邮件，也不会因你在邮箱回复而自动改变。

该快捷表显示最近 20 条记录，不是全量数据库；更早的消息到 Flamingo 查找。后台如有明确标为测试的历史记录，不应当作真实待处理申请；按实际数据保留安排处理。

### 6.3 修改表单的注意事项

只改字段标签、按钮和反馈提示时，优先用 **Website content → Form text／表单文案**，选择相应语言表单并保存，不必编辑表单标记。需要新增字段或改变流程时，在 **Contact → Contact Forms** 配置。新增字段时，还要同步检查 **Mail、Mail (2)、Messages** 及英文／爱沙尼亚语两份模板，确保字段内容出现在需要的通知里。

改组织收件邮箱时，应检查所有 12 份表单、Newsletter、Events 通知、页脚、联系方式和隐私页。不要只改 WordPress 管理员邮箱就认为全站完成迁移。

### 6.4 Turnstile 防垃圾验证与配置错误

2026-11-24 已通过 Contact Form 7 原生集成启用 Cloudflare Turnstile。Cloudflare 组件名为 The Kind Circle – WordPress forms，允许主机名 thekindcircle.ee，模式为 Managed。无需在每份表单手工复制验证码代码。此集成针对 CF7；不改变 Events Manager 的线下报名字段，也不覆盖线上自定义评论接口。

维护入口为 **Contact → Integration → Turnstile**。正常状态为 **Turnstile is active on this site.** Site Key 和 Secret Key 保存在 WordPress 运行配置中，不应写入维护文档、GitHub、截图或聊天。换域名时，在 Cloudflare Turnstile 的 Hostname management 更新允许的主机名；重建站点时需重新配置密钥，源码克隆不会带回这项设置。

此前 12 份咨询表单的 Mail (2) 使用访客邮箱作为收件人，CF7 提示 Unsafe email config is used without sufficient protection。此次保留自动回执，启用防护后逐份保存并重新校验，表单列表已无配置错误。不要为了清除警告而取消真正需要的回执，也不要将访客邮箱填到 From；组织通知仍发往 info@thekindcircle.ee，Reply-To 指向提交人。

已验证英文和爱沙尼亚语 Contact 前台生成有效的 Turnstile 响应；这只能证明浏览器端验证成功。本次未实际提交表单、未测试通知与回执收件，也未逐一提交全部 19 份 CF7 表单。Turnstile 不是 SMTP 邮件投递服务，不解决退信、发件认证或垃圾箱问题。

若访客无法提交：先看页面验证提示，检查浏览器是否阻止 challenges.cloudflare.com 脚本、域名是否允许、Integration 是否启用，再查看 Flamingo 是否已有记录；不要反复提交同一咨询。若再次出现配置警告，打开具体表单按提示定位，保存后重新检查。活动投稿的 skip_mail 设置按原流程保留。

## 7. 邮件订阅与 Newsletter

订阅入口位于首页、页脚和 Newsletter 页面。只收集订阅所需的信息，并要求单独勾选同意；报名和提交咨询不会自动加入邮件名单。

已设置二次确认：提交后先形成 **Not confirmed** 记录，需通过确认邮件完成订阅。已配置双语订阅服务页、爱沙尼亚语提示及确认邮件文本，并关闭全局邮件打开／点击追踪设置。个别订阅者后台仍可能显示独立追踪字段；不能把单个字段或已关追踪理解为完全不记录任何技术日志。

### 7.1 查看订阅者

进入 **Newsletter → Subscribers**，按邮箱和状态查找。重点区分 Confirmed、Not confirmed、Unsubscribed、Bounced 等状态。未确认邮箱不能当作已同意名单，不要为了扩大名单手动把不明来源邮箱改为 Confirmed。

历史验收曾生成一条爱沙尼亚语 Not confirmed 测试记录；这只能证明订阅入口有保存记录，不能代替确认和退订测试。记录的当前状态以后台为准。

### 7.2 准备和发送邮件

1. 先完成第 13 节的确认邮件、实际送达和退订测试，再启动正式群发。
2. 在 **Newsletter → Newsletters** 创建邮件，编辑标题与正文。
3. 保留清晰的组织身份、有效联系方式和插件提供的退订链接。
4. 明确目标语言和收件范围；先给组织控制的已确认测试地址发送测试。
5. 在桌面和手机邮箱查看排版、图片和所有链接。
6. 确认收件人数、订阅状态和内容后再发送。大量群发前还要核实 Zone 的发送限制及适合的发件方案。

目前没有发送宣传邮件，没有设置定期邮件内容、营销自动化或自动活动提醒。已配置订阅基础设施，不等于邮件运营已经开始。

**Newsletter preferences 是流程页面。** 保留其 `[newsletter]` 短代码，以及 Newsletter 设置中的 Public page 关联。不要把它删掉或改成普通宣传页面，否则确认／退订流程可能失去承载页面。

## 8. 支持、商品、合作、资源与社交媒体如何维护

### 支持和商品

当前提供物资、资金和商品三类询问。没有支付网关、购物车、库存系统、订单履约、退款或自动捐赠收据。

网站管理员需人工确认可收物资、商品可用性和价格。以后若要支持在线捐款或售卖，需要另行实施支付与业务流程，并更新隐私说明；不能直接把现有咨询表单当支付表单使用。

### 合作展示

Partner 导航打开 Partnerships／Koostöö。这里是普通 WordPress 页面区块，没有独立的 Partners 数据库；文字、图片和链接都可以在后台可视化修改，不需要代码。

新增伙伴：Pages → Partnerships → Edit，复制现有伙伴的一组区块，替换 Logo／图片、名称、介绍和网址，然后 Save。再维护 Koostöö 对应内容；如果首页也展示该伙伴，还需单独更新 Home／Avaleht 的相关区块。伙伴介绍不会在两个不同页面之间自动同步。

当前合作页是组织展示与询问入口，没有合作方账号、文件签署、合同管理或自动审批系统。按你此前确认，翻译、照片使用、合作展示许可和签名状态不再作为本次网站设计的待核对事项。

2026-11-24 已在 EN／ET 合作页加入 University of Tartu Korean Culture Club (KCC)／Tartu Ülikooli Korea kultuuriklubi (KCC) 的照片和介绍，位于茶馆介绍之后、合作咨询之前。维护时复制或编辑原生 Group，并同步两种语言；不需要改 PHP。

### 社区资源

在对应双语 Resources 页面增删外部链接。建议每月检查一次能否打开及内容是否仍适用。资源建议通过 Contact 表单提交，需人工审核后编辑页面；没有用户直接发帖功能。

### 社交图标

页脚已显示 Instagram、Facebook 和 LinkedIn 小图标，点击直接跳转；按当前需求未显示 WhatsApp。

| 平台 | 当前配置目标 |
|---|---|
| Instagram | https://www.instagram.com/thekindcirclemtu/ |
| Facebook | https://www.facebook.com/thekindcircle |
| LinkedIn | https://www.linkedin.com/company/the-kind-circle/ |

在 Website content 中修改各平台 URL 并保存。留空的平台不显示；以后确实需要 WhatsApp 时可填写相应 URL。这里只是外部跳转，不会自动同步社交帖子，也没有嵌入追踪动态。

## 9. 隐私、无障碍、搜索与基础保护

### 隐私与数据管理

有双语隐私页，说明表单、活动、订阅、托管及必要技术日志的用途。目前没有广告分析、第三方追踪嵌入或在线支付工具，因此没有建立可选广告／分析 Cookie 同意系统。以后加入 Analytics、地图、视频、支付或新的营销服务时，应先重新评估实际数据处理和告知方式。

目前隐私页写明的日常保存安排是：活动记录通常至活动后三个月；咨询和志愿者申请通常至最后相关联系后十二个月；持续关系或其他保留义务另行处理。这是已发布的网站运营约定，**目前由管理员人工执行，没有自动删除任务**。执行时同时考虑导出文件、邮箱副本和备份。

### 无障碍

已做响应式布局、语义标题、表单标签、跳转正文链接及基础键盘／焦点样式，并有反馈联系方式。桌面和手机布局已经目视检查，但没有做完整读屏、各浏览器组合测试或正式 WCAG 审计，不能宣称获得无障碍认证。

### 搜索引擎

有页面标题支持、双语 URL、基础语言关联和首页描述；报名确认页设置不索引。当前源码里的自定义描述主要为首页填写，其余页面还没有逐页完善描述。

没有完成 Search Console 验证、站点地图提交、逐页搜索策略、完整社交分享卡片或收录结果检查。不保证搜索引擎立即收录或排名。

### 基础运行与保护

HTTPS 访问已验证，核心／插件／主题自动更新已开启，未购买付费插件或付费安全试用。已使用表单验证、后台权限校验和本地蜜罐等基础措施。

尚未建立持续运行监控、告警、安全审计或专门的恢复演练。这些是后续运维工作，不应把自动更新视为全部安全维护。

## 10. 更新、备份与恢复

### 10.1 现有备份

在 Zone → Web applications → My installs → WordPress → **Snapshots** 已生成：

- `TKC launch baseline 2026-10-26`
- `TKC final launch 2026-10-26 v1.0.3`

上线记录显示前两份均约 **58.58 MiB**。2026-10-27 变更前新增 `Before Events content source 2026-10-27`，约 **92.42 MiB**；源码及正文另外保存在本地 `backups/2026-10-27-event-source/`。Zone 界面提示快照 **14 天后自动删除**；这些不是永久备份，且不能假定历史快照现在仍可用。没有对正式站执行 Restore，也没有声称恢复已经验收。

近期新增功能的变更前源码和内容导出保存在本地 backups/ 对应日期目录。2026-11-04 的新增项目备份包含原 Site Tools 1.6.0、167 条内容的 WXR 和六页原正文；这不等于完整数据库／媒体备份。

### 10.2 什么时候先备份

大幅改版、替换主题、安装插件、升级 PHP、调整语言／固定链接或重要活动发布前，先创建一个名称清楚的快照。自动更新已启用，也应安排独立、持续的备份策略，不能只依靠这两份会到期的上线快照。

长期方案至少要覆盖 **数据库、uploads 媒体、自定义主题与插件，以及 htdocs 同级的 tkc-private-city-eggs 受保护照片目录**，并把可恢复副本保存在主机之外；建议在测试副本做一次恢复演练。截至本手册记录，长期独立备份与恢复演练尚未验收。City Surprise 和 Sky 项目的私有投稿 ZIP 分别导出，不能互相替代；XML 导出也不包含实际图片。

### 10.3 更新流程

1. 先确认备份可用，记录当前版本。
2. 较大变更优先在测试副本验证；Zone 提供 Staging 入口，但本次没有建立并验收完整测试环境。
3. 更新后检查首页、语言切换、活动详情、报名、联系表单、订阅和后台。
4. 出问题时先定位是内容、主题、TKC 工具还是第三方插件，避免同时改很多项。
5. 需要恢复前，先保留故障后的新报名和咨询；恢复旧数据库会覆盖之后的数据。

第三方插件可经官方更新渠道维护；自定义主题和 Site Tools 没有独立的远程自动发布渠道。开启自动更新，不代表本地源码变更会自动上传到服务器。

### 10.4 不建议随意做的操作

不要重新初始化现有站点、删除映射页面后重建、直接停用依赖插件、替换自定义主题或修改数据库中的初始化标记。不要在没有备份时直接升级主要运行环境。

**Tools → TKC Website → Apply configuration improvements** 是部署维护按钮，会重新应用部分语言、菜单、媒体或服务设置；它不是日常“保存内容”按钮，运营人员无需反复点击。

## 11. 哪些部分自己能维护，哪些需要开发支持

| 任务 | 通常可自行在后台完成 | 需要注意／开发支持 |
|---|---|---|
| 改普通文案、正文图和按钮 | 是，Pages／Media | 双语分别保存，检查已有动态区块 |
| 增加活动、改时间、设名额 | 是，Events | 按手册填双语字段，测试特殊规则 |
| 查看申请、标记跟进 | 是，Flamingo／TKC Website | 回复要在邮箱完成 |
| 制作邮件 | 是，Newsletter | 先完成正式发送前验收 |
| 改导航 | 是，Menus | 两种语言分别维护 |
| 新增普通页面 | 是，Pages | 语言关联、导航、入口需另外设置 |
| 修改全站页眉／页脚内容 | 是，Website content | 双语介绍分别填写；页脚链接在 Menus |
| 更换 Logo／社交链接 | 是，Website content | Logo 从媒体库选择，链接填写网址 |
| 新增历史活动卡片 | 是，Events | 新增已结束且发布的活动，无需手写卡片 |
| Our team 团队成员 | 是，Pages → Our team／Meie meeskond | 编辑成员照片、姓名、职责及 LinkedIn 链接 |
| 新增合作伙伴介绍 | 是，Pages → Partnerships／Koostöö | 复制伙伴区块，首页展示需另维护 |
| 活动相册 | 是，Events → Add Media → Create Gallery | 英／ET 正文分别插入，可复用媒体 |
| 给报名者发提醒 | 是，Bookings 导出后在组织邮箱密送 | 自动定时提醒尚未实施 |
| 发布 City Surprise | 是，City Surprise | 线索、手势、塔林截止和双语字段 |
| 审核天空照片 | 是，Online projects → Submissions | 批准后公开；邮箱只在后台 |
| 扩展筛选、未来线下分页、候补或自动提醒 | 需要 | 历史与线上分页已完成；手工报名提醒可按第5.9节操作 |
| 增加支付、订单或会员 | 需要 | 需要新增业务与技术方案 |
| 调整全站视觉和布局断点 | 通常需要 | 品牌配色、主题布局等结构变更仍属于开发工作 |
| 迁移主机／重建站点 | 需要 | 源码包之外还要数据库和媒体 |

## 12. 日常维护日程与故障处理

### 每次活动前

检查两种语言日期、地点、现场语言、人数及报名方式；用手机打开实际链接；核实报名开放／截止；确认实际名单和通知渠道。茶馆活动与其他活动一样，在 Events 更新后检查两种语言公开效果。

### 每周

查看组织邮箱和 Flamingo；更新咨询跟进状态；看 Bookings 异常与取消；检查待举行活动及提醒名单；处理 City Surprise 公开打卡和获选公告；审核 The Sky, The City 待审照片。确认自动更新后主要页面仍能使用。

### 每月

检查外部资源和社交链接；审阅订阅异常及退信；清理已到保存期限的数据；确认备份策略有效并检查恢复材料；检查表单垃圾信息和网站基础状态。

### 每季度或重大变更后

检查恢复能力、权限、插件必要性、隐私说明、双语内容一致性和性能。域名与主机续费也要定期查看 Zone 通知；截图曾显示域名自动续费开启、到期日为 2027-10-16，后续以 Zone 实时账单和域名状态为准。

| 现象 | 先检查什么 | 处理入口 |
|---|---|---|
| 表单显示成功，但没收到邮件 | Flamingo 是否有记录、垃圾箱、发件服务和邮件日志 | Flamingo、Zone 邮件；不要重复要求访客提交 |
| 活动没有出现 | 是否 Published、时间是否未来、列表数量限制、语言页面是否正常 | Events、Pages |
| 报名显示满员 | 实际已确认人数、票种容量、待处理记录和开放时间 | Bookings、活动票种 |
| EN／ET 跳转不对 | 翻译关联、菜单页面、页面是否被删除重建 | Pages → 语言面板、Menus |
| 改了页面但看不到效果 | 是否保存到正确语言、是否编辑了动态区块、浏览器／服务端缓存 | Pages；必要时由维护人员检查缓存 |
| 旧活动仍有介绍页 | 自然过期不会一定撤下详情页 | 按运营需要保留回顾或设草稿 |
| Newsletter 确认／退订异常 | Public page 语言关联、短代码、订阅状态、邮件实际链接 | Newsletter、服务页面 |
| 更新后页面异常 | 最新更新和备份、主题／插件依赖 | Zone、Plugins；先保存新增数据再决定恢复 |
| 网站完全无法访问 | 域名、DNS、证书、主机和应用状态 | Zone；不要同时重装 WordPress 和改 DNS |
| 活动正文图片太小 | 是否插入小尺寸单图，能否改为 Gallery | Events → Add Media → Create Gallery |
| Sky 投稿后看不到照片 | 是否仍为 Pending、是否明确同意公开、源项目是否已发布 | Online projects → Submissions；批准后刷新 |
| City Surprise 投稿需要撤下 | 对应公开评论是否 Approved | Check-ins → Manage comment，改 Pending／Trash |
| 线上项目不能投稿 | 是否暂停／结束、表单是否过期、图片是否大于5 MB | Online projects 状态；刷新后重试 |
| 修改了 Our team／伙伴但另一语言没变 | 是否只保存了一种语言或只改了详情页 | 分别修改双语 Pages，首页展示也需单独更新 |

## 13. 未完成、未验收及下一阶段事项

本次修复已完成活动正文统一管理，茶馆现为站内报名、现场语言 English；原“外部报名链接”和“现场语言未填”不再列为当前待办。

这部分以当前可确认的需求和实现为准；没有把用户此前取消核对的翻译、活动日期、照片与合作展示许可再列为阻塞项。

### A. 优先补齐的交付事项

| 优先级 | 项目 | 当前实际情况 | 完成标准 |
|---|---|---|---|
| P1 | 邮件实际送达 | 接口接受发送和后台留存已测，收件箱未核实 | 组织通知、提交人回执、活动确认及订阅确认分别收件测试；需要时核查发件认证与发送方案 |
| P1 | 订阅确认至退订完整流程 | 已生成 Not confirmed；未完成确认后退订验收 | 收到确认邮件→点击→后台 Confirmed→测试邮件→退订→后台 Unsubscribed，并核实不再发送 |
| P1 | 长期备份与恢复验收 | 有历史Zone快照及本地变更前导出；长期完整备份、恢复未验收 | 持续备份数据库和文件、异地保留、在测试副本成功恢复 |
| P2 | 后台直接登录交接 | Zone 登录可用；未提供或验证独立明文密码 | 由账号持有人确认长期登录／恢复方式，按需要配置工作人员权限 |
| P2 | 活动运营细节 | 自动确认已配置；常规报名与满员已测 | 已核实邮箱导出；继续验收取消后的名额释放、实际通知和特殊票种，明确负责人 |

未确认测试订阅者的退订入口曾显示 **Subscriber blocked**。这条测试没有证明已确认订阅者无法退订，也没有证明退订成功；必须完成上表所述完整流程，才能关闭该验收项。

### B. 当前是简化实现，后续扩展才会具备

| 项目 | 现状与边界 |
|---|---|
| 历史活动后台管理 | 2026-10-28 已完成 Events 自动归档与双语详情 |
| 大量活动检索 | 历史活动已有每页 6 项分页；自定义分类筛选和未来活动分页尚未建设 |
| 每周茶馆场次 | 只有首场数据及计划说明，没有完整重复场次排期 |
| 在线捐款 | 只有咨询，无支付及自动捐赠凭证 |
| 商品售卖 | 只有询问，无购物车、订单、库存、支付和物流 |
| 志愿者管理 | 有岗位说明、申请和跟进，无完整成员档案、排班或自动证书 |
| 自动邮件运营 | 有订阅基础，无正式邮件计划或自动活动提醒 |
| 访客自助流程 | 无专门会员中心、自助取消、二维码签到或候补工作流 |
| 数据自动清理 | 隐私页保存周期需人工执行 |
| 自动内容同步 | 英／爱沙尼亚语文案、社交媒体、合作方报名数据均不自动同步 |

这些应按实际运营需要确定下一阶段范围，不意味着全部都是当前已承诺但漏做的需求。

### C. 尚未完成的质量与运营验收

- 邮件确认和退订全流程，以及各类实际邮件的收件箱送达。
- 完整备份恢复演练、长期监控和告警。
- 全部 12 个表单逐一端到端提交测试；本次重点测一般咨询和爱沙尼亚语验证提示。
- 所有报名取消、重复场次、复杂票种和邮件通知分支；名单导出入口与 E-mail 选项已核实，但没有实际发送活动群发提醒。
- 全浏览器／设备矩阵、读屏、正式无障碍审计、负载测试及独立安全审计。
- Search Console、站点地图提交、逐页描述和社交分享效果。

## 14. 已有验收证据与交付文件

### 当前已验证的重点流程

- 双语公开页面、语言关联、首页及 Activities 动态列表；Activities 仍由原生 Columns／Shortcode 区块组成。
- Events 统一维护双语详情、自然结束后归档、共享名额与访客免账号报名；剩余名额从插件读取，不手填。
- Events Gallery：原有茶会价目表相册、原图放大、翻页、键盘关闭、焦点恢复；EN／ET 展示及窄屏布局。
- Our team／Meie meeskond 已独立为页面，含六位成员照片和职责；About us 原空白团队栏目已移除。
- 2026-11-02 已查看活动名单导出和 E-mail 列；未发送提醒邮件。
- City Surprise 已实测邮箱必填、公开确认、即时公开打卡、EN／ET 共享、邮箱不在前台 HTML 中、隐藏评论后原照片链接拒绝。
- The Sky, The City 已实测真实匿名投稿进入 Pending；未批准照片拒绝公开访问；审核、拒绝、回收站、恢复为 Pending 和私有邮箱保护。
- Sky 私有项目 13 张合成照片验证 12+1 分页、双语共享、放大翻页；5 MB 限制、伪造图片和必填确认；暂停后旧表单被拒绝，结束后保留图库；图片元数据清除、ZIP 中 13 条记录及 26 个图片文件。
- Sky 全部 14 份测试投稿、私有项目和关联页已移入回收站，没有公开合成照片或发送邮件。
- Sky 公开表单已检查双语 390px 布局，无横向溢出；实体手机拍照选择器和滑动手势未做实机验收。
- 2026-11-24：KCC 双语合作介绍及照片已在公开页验证，爱沙尼亚语 390px 无横向溢出。
- 2026-11-24：Turnstile 原生集成已启用；12 份咨询表单保存重校验后，19 份 CF7 表单列表配置错误为 0；EN／ET Contact 前台均生成有效验证响应。未提交真实咨询或发送测试邮件。

### 系统组成与版本记录

| 组件 | 最近交付记录 | 用途 |
|---|---|---|
| WordPress | 7.1.5，2026-11-24 后台所见 | 内容管理 |
| The Kind Circle 主题 | 1.1.3，交付源码 | 品牌和布局 |
| The Kind Circle Site Tools | 1.9.0，2026-11-17 已部署 | 双语活动、Gallery、City Surprise、Sky、My Pet Family 和表单流程 |
| Polylang | 已启用，版本以后台为准 | 双语页面关联 |
| Contact Form 7 | 已启用，版本以后台为准 | 咨询和图片投稿表单 |
| Flamingo | 2.6.4，近期后台所见 | 私有提交记录 |
| Events Manager | 已启用，版本以后台为准 | 线下活动和报名 |
| Newsletter | 已启用，版本以后台为准 | 单独同意的订阅和邮件 |

自动更新后版本可能变化。自定义源码包不会因修改本地文件而自动部署。

### 交付文件和恢复边界

工作目录：使用管理员本地项目目录；不要公开操作备份。

- WEBSITE-COMPLETE-GUIDE-ZH.md：本手册可编辑原稿；output/pdf 中为本次更新 PDF。
- WEBSITE-HANDOVER.md：按日期记录变更、备份和验收。
- EVENT-GALLERY-GUIDE-ZH.md：活动相册操作。
- CITY-SURPRISE-GUIDE-ZH.md：City Surprise 发布和公开打卡。
- SKY-CITY-GUIDE-ZH.md：Sky 项目与审核图库。
- site-source/tkc-community/、site-source/tkc-setup/：主题和站点工具源码；同目录 ZIP 为安装包。
- backups/：变更前素材和内容导出；output/sky-city/verification.json 等文件记录实际验收。

仅有源码 ZIP 不能完整恢复网站。页面、表单、报名、投稿和订阅主要在数据库，媒体在 uploads 和受保护照片目录。恢复旧数据库前应保存之后新增的报名和投稿。

## 15. City Surprise：每期城市探索与公开打卡

### 15.1 发布一期

City Surprise 是 Online Activities 中的一类活动，与 The Sky, The City 并列。首页和 Activities 读取统一线上列表：截止时间未到属于 Ongoing，到期进入 Past；线上列表默认每页6项，首页预览每页3项，独立于线下历史活动分页。

1. 后台 City Surprise／城市彩蛋 → Add City Surprise。
2. 输入英文标题和任务正文；在 Clue image／线索图片中选择实际地点线索。
3. 在 Featured picture／封面图中点击 Choose cover 选择列表封面；未设置时使用通用插画，不会拿线索图代替。封面只用于首页和 Activities，进入详情才显示线索图片。两种语言共用同一套图片。
4. 填写 Hint 区域提示、Required gesture 指定手势和塔林当地截止日期／时间。
5. 填写爱沙尼亚语标题、正文、提示及手势，预览后发布。
6. 每期的双语详情自动生成；日常从 City Surprise 修改，不必到 Pages 复制正文。

到期后自动关闭提交入口。要提前结束，修改截止时间为过去并 Update；旧页面也不能逾期提交。已有公开打卡保留。

正文支持两种写法：只写任务说明时，系统补上 Hint、Photo mission、指定手势及固定说明；若正文已经按完整任务排版，并含有 Hint 或 Vihje 标题（使用编辑器 Heading／标题格式），前台直接展示这份完整正文，不再重复追加栏目。英文与爱沙尼亚语分别维护。下方区域提示字段继续用于活动列表，截止时间和图片仍在对应设置中维护。

### 15.2 投稿规则与公开范围

| 字段 | 要求 | 对外展示 |
|---|---|---|
| 昵称 | 必填 | 公开 |
| 邮箱 | 必填 | 私有，仅供后台联系 |
| 打卡照片 | 一张，必填 | 明确同意后公开 |
| 推荐地点／地址／Comment | 选填 | 随打卡公开 |
| 公开确认 | 必选 | 表明参与者同意公开上述内容 |

新投稿会立即作为该期下方的 Community check-ins 显示，不采用 Sky 的先审后公开流程。每页10条、最新在前，EN／ET 共用记录。无需登录，也不自动订阅或发送邮件。

照片需包含目标地点及指定手势，不需要露脸。按当前服务器能力支持 JPG、PNG、WebP、HEIC／HEIF，单张上限10 MB，自动处理方向、尺寸与元数据；若服务器以后不支持 HEIC，先导出 JPG。旧“仅后台可见”表单收集的私有记录不会自动变为公开。

### 15.3 查看、隐藏及获选公告

1. City Surprise → Check-ins，选择期次，查看照片、私有邮箱及推荐内容。
2. 打开投稿，点击 Manage comment，进入原生 Comments。
3. Approved 公开；改 Pending 并 Update 或移入 Trash，会隐藏文字与照片，原公开图片链接也停止显示。
4. 真实邮箱保存在私有投稿，不在原生公开评论的作者 Email 中；可通过 Private contact 返回私有联系资料。
5. 截止后在 Check-ins 中选择一名获选者，再在期次编辑页勾选 Publish selected nickname 并 Update。获选公告与打卡列表独立。

Comments 中撤下不等于删除私有投稿；Flamingo 投稿移入回收站会同步隐藏关联评论。保留／恢复时同时检查两边状态。

### 15.4 备份

Setup／使用说明 → Download private check-in backup，导出照片和包含私有邮箱的投稿清单。照片存放在 htdocs 同级 tkc-private-city-eggs，匿名访问由公开状态控制，不是无条件公开的媒体链接。

此 ZIP 不是一键恢复包，应与数据库和文件备份一起保存。它不包含 Sky 项目的投稿；Sky 使用自己的导出按钮。

### 15.5 三类线上投稿的点赞和评论

City Surprise、The Sky, The City 与 My Pet Family 的每条公开投稿下方都有红心和点赞数。点击红心点赞，再次点击取消；状态会在当前浏览器刷新后保留。英文和爱沙尼亚语共用计数。

点击 Comments／Kommentaarid 或 Read or add a comment，展开讨论。评论仅需填写昵称和 Comment，均必填；昵称最多80字符，评论最多2000字符，无需账号、邮箱或登录。昵称和评论公开。每次加载10条，更多评论可点 Load more comments。重复发送相同昵称与内容会去重；基本防垃圾限制可能要求稍后重试。

管理入口：WordPress → Comments，类型筛选可选 Online activity comments／线上活动评论。可以编辑、Unapprove 或 Trash 一条评论；这不会撤下其所属照片。若撤下原投稿，则其评论与点赞入口也不再公开，恢复公开后会保留原有互动记录。Sky 图片仍须先审核，City Surprise 既有投稿规则不变。普通讨论评论与原打卡记录分别管理。

匿名点赞通过浏览器的签名标识记忆，首次点赞时设置 HttpOnly、SameSite=Lax 的 Cookie，期限180天；服务器只保存派生哈希。更换浏览器或清除 Cookie 后会被视为新访客，这不是实名投票或一人一票系统。评论不保存邮箱、IP或浏览器代理字段，也不自动订阅或发通知邮件。

互动数据需完整数据库备份：点赞在带数据库前缀的 tkc_online_likes 表，评论在 WordPress comments／commentmeta 表；WordPress XML和私有照片ZIP均不能单独恢复点赞记录。

## 16. The Sky, The City：审核后公开的照片分享

### 16.1 项目和页面入口

英文：https://thekindcircle.ee/en/activities/the-sky-the-city/

爱沙尼亚语：https://thekindcircle.ee/et/activities-et/the-sky-the-city-et/

参与者分享同时包含天空和城市的照片，不要求手势、精确地址或 GPS。项目按长期开放设计，与每周 City Surprise 分开管理。入口位于首页和 Activities 的 Online Activities 中。


### 16.2 日常编辑与状态

Online projects／线上项目 → The Sky, The City：主标题和正文是英文，English card summary 是英文卡片简介；对应 Estonian 字段管理另一语言。Featured image 可更换卡片封面，目前使用天空与城市插画。Update 后，列表和双语详情自动读取同一项目。

| 状态 | 表单 | 在线上列表的位置 | 已批准照片 |
|---|---|---|---|
| Open | 可投稿 | Ongoing | 继续显示 |
| Paused | 关闭 | Ongoing，显示暂停 | 继续显示 |
| Ended | 关闭 | Past | 继续显示 |

状态在服务器接收投稿时再次核对。详情 Pages 是自动显示入口，保留其短代码；内容统一从 Online projects 编辑。

### 16.3 投稿表单

必填：昵称、有效邮箱、城市、一张照片，以及确认有权分享图片并同意公开展示的勾选框。选填留言最多200字符。

只接受 JPG／JPEG、PNG、WebP，最大5 MB；HEIC需先导出为JPG。这与 City Surprise 的10 MB／HEIC设置不同。图片会验证实际内容、缩小、生成缩略图并清除嵌入元数据。

成功提示：Thank you for sharing your sky! Your photo has been submitted for review.

提交成功表示进入待审核，不代表已经公开；不要求账号、不定位、不自动发邮件，也不自动订阅 Newsletter。

### 16.4 审核和撤下

1. Online projects → Submissions／投稿审核，默认 Pending；可按项目或状态筛选。
2. 点击昵称或照片，查看原图、城市、留言及私有邮箱。
3. Approve／批准公开后进入照片墙，系统记录首次批准时间作为发布日期。
4. Reject／拒绝或撤下、Return to pending 或 Move to Trash，都会停止公开显示，原公开图片链接也停止访问。
5. 在 Trash 找回投稿，Restore to pending 恢复后需重新批准。

邮箱不出现在公开卡片、放大详情或前台数据中。联系参与者请使用后台私有邮箱，通过组织邮箱发送相关消息。

### 16.5 照片墙与表单维护

页面顺序为活动介绍 → Share Your Sky 提交表单（暂停／结束时显示对应提示）→ 最下方 Shared skies 投稿。电脑和手机均一行一条，卡片边距与 City Surprise 接近；照片不裁切，最大显示高度560px，窄屏自动缩小。按首次批准时间倒序，每页12张，通过页码浏览旧投稿；点图仍可放大并切换同页照片。每条公开投稿下有红心点赞数和免登录评论，维护方法见第15.5节。留言表情保持正常文字大小。

修改字段标签、提交按钮和成功提示，优先用 Website content → Form text，选择 TKC The Sky, The City [EN]／[ET]。需要调整正文说明或结构时再进入 Contact → Contact Forms 的对应表单。保留程序使用的字段名、必填、长度和公开确认设置；不要打开 Mail／Mail (2) 作为临时群发方式。

### 16.6 备份与数据保留

Online projects → Setup／使用说明 → Download private sky submission backup。ZIP包括投稿、私有邮箱、审核状态、展示图和缩略图，应作为内部资料保存。

图片与 City Surprise 共用非Web目录 tkc-private-city-eggs，但两个项目各自导出和鉴权。整站备份仍需数据库、网站文件、uploads 与受保护照片目录；XML本身不含图片。

永久删除私有投稿会删除对应图片；日常先用回收站。按隐私页执行保留周期，没有新增自动清理任务。

## 17. My Pet Family：长期宠物照片与故事

英文入口：https://thekindcircle.ee/en/activities/my-pet-family/

爱沙尼亚语入口：https://thekindcircle.ee/et/activities-et/minu-lemmikloom-on-pereliige/

在 **Online projects → My Pet Family** 修改英文标题、简介、正文及对应 Estonian 字段。Featured image 是列表与详情封面；当前使用用户提供的紫色宠物海报。项目长期开放，无截止日期。Open 接收投稿；Paused 暂停；Ended 移到历史列表。不要通过更改详情 Pages 的短代码来编辑内容。

参与者必填昵称、私有邮箱、宠物名字、一张照片、宠物故事及公开同意。照片支持 JPG／PNG／WebP，最大 5 MB；故事最多 1,000 字符。无需登录。投稿先待审核，批准后才公开；不自动订阅或发邮件。不要把 Sky 的城市字段标签直接用于宠物表单。

在 **Online projects → Submissions** 按项目筛选，审阅后 Approve，或 Reject／Trash；撤下后照片不再公开。审核界面针对宠物显示 Pet name／Story。公开图文位于页面底部，一行一条；红心、计数和昵称评论复用第15.5节的免登录互动。邮箱仅后台可见。表单文案位于 Contact 的 TKC My Pet Family／TKC Minu lemmikloom on pereliige。

宠物与 Sky 共用投稿存储和私有导出：备份必须覆盖完整数据库及受保护照片目录，导出时按项目字段区分记录。源码不含真实投稿或邮箱。本版已有项目、表单和双语页面；宠物真实照片上传至审核公开的完整流程仍需使用受控测试资料验收。

### 17.1 图片不显示与 Newsletter 警告

Site Tools 1.9.0 添加兼容处理，为 Newsletter 缺失的 contract_key 设置提供空默认值，避免 PHP Warning 混入受保护图片响应而破坏图片。未修改 Newsletter 第三方插件文件，也未添加付费授权。Sky 缩略图文件缺失时还会回退到原图，前提是投稿仍允许访问。

若再次出现破图：确认投稿已批准／公开、原图文件仍在、图片请求没有被 PHP 警告污染，再检查 Site Tools 和 Newsletter 兼容性。不要把受保护照片移入公共 uploads 绕开审核权限。回收站或未批准照片不可公开访问属于正常行为，不应当作显示故障。

## 18. 常用操作速查

| 我想做什么 | 去哪里 | 最后一步 |
|---|---|---|
| 改组织介绍 | Pages → About us／Meist | Save，检查另一语言 |
| 改团队成员 | Pages → Our team／Meie meeskond | 编辑照片、头衔、语言和寄语后 Save |
| 增加合作方 | Pages → Partnerships／Koostöö | 复制区块，更新双语及需要的首页 |
| 发布线下活动 | Events → Add New Event | 填双语、时间、报名后 Publish |
| 放多张活动大图 | Events → Add Media → Create Gallery | Insert gallery，再 Update |
| 发报名提醒 | Events → Bookings → 活动 → Export | 加 E-mail，邮箱去重后 BCC |
| 发一期城市线索 | City Surprise → Add City Surprise | 填截止／手势／双语后 Publish |
| 隐藏一条城市打卡 | Check-ins → Manage comment | Pending 或 Trash |
| 审核天空照片 | Online projects → Submissions | Approve 或 Reject |
| 管理线上投稿评论 | Comments → 类型 Online activity comments | 编辑、Unapprove 或 Trash |
| 暂停天空投稿 | Online projects → 项目 → Submission status | Paused，再 Update |
| 改页脚社交链接 | Website content | 修改 URL 后 Save |
| 准备 Newsletter | Newsletter → Newsletters | 先测试确认、送达和退订 |

三类线上投稿的关键区别：City Surprise 新投稿即时公开，可事后审核；The Sky, The City 与 My Pet Family 先进入 Pending，批准后公开。三类投稿邮箱均必填且仅供后台查看。

## 19. GitHub、交付源码与网站设置的边界

仓库：https://github.com/LanxiangZhangAlex/The-Kind-Circle

源码、公开维护文档和 PDF 可在仓库查看。git push 只同步仓库，不自动部署 WordPress。团队、KCC 伙伴和表单集成是线上数据库内容／设置，不会因为提交源码而被完整导出；原始 content.json、team-page.php 等初始化种子不代表当前线上人员和伙伴名单。禁止在正式站重复运行初始化以恢复普通页面。

完整恢复仍需数据库、uploads、受保护投稿目录以及 WordPress／Zone／Cloudflare 配置。密钥、邮箱名单、投稿、数据库导出和本地 backups 不发布到公开仓库。部署时参考 docs/DEPLOYMENT.md；日常可视化编辑参考 docs/MAINTENANCE.md。

## 2026-12-06 邮件故障修复补充（Site Tools 1.9.1）

Zone 已限制网站发信；插件更新不能解除主机商的封锁。Tools → Mail queue／邮件队列现提供保存待发、暂停和恢复。当前保持 PAUSED：新通知进入私有数据库队列，不继续投递到被封锁的通道。须等 Zone 确认解封后，再检查待发邮件并恢复。

运行后每60秒最多交给传输层一封邮件；服务器定时任务每5分钟触发 wp-cron.php，网站访问也可触发队列。因此低访问量时，两三封通知可能需要数分钟陆续发出。queued 是已保存，handed_off 仅表示 WordPress 传输接口接受，不能证明 Zone 放行或邮箱收件。失败最多尝试3次；发送途中结果不确定的 uncertain 不自动重发，需先查日志。

发出后正文、地址等载荷与临时附件副本清除，仅保留7天简要主题／状态记录；待发、失败和不确定邮件留待处理。备份包含 tkc_mail_queue 表及受保护照片目录下 mail-queue 子目录。不要在有待发邮件时直接停用或回退旧版插件。Newsletter 如使用独立 SMTP／API 通道不受此队列限制，不能直接开展群发。

活动管理员通知统一发往组织邮箱，由 Zone 邮箱转发副本给两位管理员、保留 info 原件；已关闭额外的活动所有者副本，避免重复通知。个人目标地址保存在 Zone 配置中，不发布到本仓库。

解封后的验收：恢复队列 → 对照 Zone 发信日志 → 核实真实收件和转发，再补发旧报名的遗漏通知。12月4日已被 discard 的信不在新队列中，不能按已自动补发处理。本补充记录的是配置与暂停入队验证，不代表解封或最终送达已完成。完整 PDF 为此前 2026-11-24 版本；本次补充以本 Markdown 和英文维护说明为准。

## 2026-12-07 表单滥用修复补充（Site Tools 1.9.2）

Zone 已确认：11月24日的封锁由 Contact 咨询表单向黑名单地址发送自动回执触发，当时尚未接入当天稍后配置的 Turnstile。此前仅根据限频通知推断原因不准确；邮件排队只能限制频率，不能防止表单被滥用，也不能解除 Zone 封锁。

12 个双语咨询表单的 Contact → Mail → Use Mail (2) 均已关闭。提交成功提示保留，管理员通知仍发往组织邮箱，Reply-To 仍为提交者地址。新初始化也默认关闭自动回执；不要为了显示“已收到”而重新开启。照片投稿保留 skip_mail。

CF7 使用原生 Turnstile 服务端验证；Site Tools 会在原生集成停用时拒绝提交。独立的活动报名、Newsletter 订阅和线上评论写入也增加服务端校验，必须取得 Cloudflare 验证成功、本站域名一致、表单用途一致的结果，才允许继续。缺少令牌、格式错误、过期／重复使用、无效令牌、验证服务故障均拒绝。看评论和点赞继续使用原有 nonce 与限频；后台编辑／取消报名、发提醒不属于新报名校验，后台订阅导入和定时任务保持可用。

密钥只在 Contact → Integration → Turnstile 维护；不要复制到仓库。两个插件都要保持启用。Tools → Form protection／表单防护可查看状态，运行不发邮件的拒绝测试和真实挑战验证。诊断通过只证明验证链路，不能当作邮件送达。修改后检查英／爱语前台、Flamingo、报名和订阅记录；不要为解决错误而关闭验证。

邮件队列仍保持暂停，须等 Zone 确认解封，审查待发收件人与过期链接后再恢复，并核对 Zone 日志及真实邮箱。GitHub 测试、线上验证、主机解封、实际收件是四件不同的事。已有邮箱转发与网站发信也应分别验证。本补充以 Markdown 为准，旧 PDF 不包含本次修复。

本次线上验收：无效诊断令牌在 Siteverify 返回 HTTP 200 后被拒绝；真实浏览器挑战通过服务器域名／用途校验，未创建邮件或记录。英／爱语报名和订阅入口、展开后的线上评论表单均取得令牌。GitHub 通过25项防护、41项评论交互、23项队列、22项描述测试。后台显示核心／插件／主题均为最新。邮件队列仍为 PAUSED，仅有原来的一封测试通知；尚不能宣称恢复送达。

## 2026-12-07 15:10 EET 邮件恢复验收

Zone 支持已确认解除限制。检查队列后已恢复 RUNNING：原来仅有一封 Events Manager 测试邮件，没有积压的参与者通知。该信15:07交给传输层，并已在管理员 Gmail 收件箱实测收到，SPF／DKIM／DMARC 均通过。

随后通过公开 Contact 表单和原生 Turnstile 提交一条不含参与者资料的诊断留言，仅生成管理员通知。15:10队列交付后，管理员 Gmail 收到收件人为组织邮箱的转发副本，Received 邮件头明确显示 ZoneMTA Forwarder，验证了“网站 → 组织邮箱 → 管理员 Gmail”链路，邮件认证通过。两封诊断邮件均为 handed_off，目前没有待发项；继续维持每60秒最多交付一封。

本状态取代上文此前的 PAUSED。另一管理员的个人邮箱及组织 webmail 中保留的原件未直接查看；Zone 后台登录已过期，本次使用真实 Gmail 收件及转发邮件头验收，没有重新查看 Zone 发信日志。队列启用前被 discard 的旧通知不会自动补发，需要另外核对并避免重复确认。表单防护及咨询自动回执关闭设置继续保留。
