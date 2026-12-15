<style>

.displaynone {
    display: block !important;
    visibility: hidden !important;
    height: 0 !important;
}

#log_table .row.align-items-center {
    gap: 10px;
}
input#startdate {
    width: auto;
}
 .input-container {
  position: relative;
}

.input-container i {
  position: absolute;
  left: 80px; /* Adjust the left position as needed */
  top: 50%;
  transform: translateY(-50%);
  color: #555; /* Adjust the color as needed */
   opacity: 0; /* Hide the icons by default */
  transition: opacity 0.3s ease; /
}
.input-container:hover i {
  opacity: 1; /* Show the icons on hover */
}
.input-container i.fa-plus-circle {
  left: auto;
  left: 45px; /* Adjust the right position as needed */
}
.fa-plus-circle:before {
    content: "\f055";
    color: #2496b2;
}
.ui-widget.ui-widget-content {
    border: 1px solid #c5c5c5;
    width: fit-content;
}
 .ui-widget-header {
    border: 0px!important;
    background: #ffffff !important;
    color: #fffbfb !important;
    font-weight: bold;
  }
  .ui-datepicker .ui-datepicker-title {
    margin: 0 2.3em;
    line-height: 1.8em;
    text-align: center;
    color: black;
}
.ui-state-default, .ui-widget-content .ui-state-default, .ui-widget-header .ui-state-default, .ui-button, html .ui-button.ui-state-disabled:hover, html .ui-button.ui-state-disabled:active {
    border: 0px solid #c5c5c5;
    background: #ffffff !important;
    font-weight: normal;
    color: #454545;
}
.ui-state-default, .ui-widget-content .ui-state-default, .ui-widget-header .ui-state-default, .ui-button, html .ui-button.ui-state-disabled:hover, html .ui-button.ui-state-disabled:active {
    border: 0px solid #c5c5c5 !important;
    background: #ffffff !important;
    font-weight: normal;
    color: #454545;
}
.ui-state-highlight, .ui-widget-content .ui-state-highlight, .ui-widget-header .ui-state-highlight {
    border: 1px solid #dad55e;
    background: #0073ea !important;
    color: #777620;
}

.ui-datepicker-trigger {
    position: absolute;
    top: 50%;
    right: 8px; /* Adjust the right value based on your preference */
    transform: translateY(-50%);
    cursor: pointer;
  }
  .input-container {
  position: relative;
}
button.ui-datepicker-close {display: none;}
 input[type="file"] {
            display: none;
        }
               .ui-state-active, .ui-widget-content .ui-state-active, .ui-widget-header .ui-state-active, a.ui-button:active, .ui-button:active, .ui-button.ui-state-active:hover {
    border: 1px solid #003eff;
    background: #007fff;
    font-weight: normal;
    color: #0073ea !important;
}

/* ADDED BY 02-02-2024 */

	div#learnerModal .modal-dialog {
        max-width: 800px;
    }

    .d-grid{
        gap: 20px;
        display: grid;
    }

    .btn__content {
        gap: 50px;
        display: grid;
        align-items: center;
        justify-content: center;
    }

    .learner__content {
        min-height: 400px;
    }
/* 
    .learner__btns {
        display: grid;
        align-items: center;
    } */

    .learner__table {
        width: 40%;
    }

    .learner__btns {
        width: 20%;
    }
    .combo__content .combo {
        width: 220px;
        align-items: center;
    }

    .filter__btn {
        width: 220px;
        text-align: center;
    }

	.grade__content .grade {
		width: 220px;
		align-items: center;
	}

	.filter__btn button {
		width: 167px !important;
		padding: 10px !important;
	}

	div#learnerModal .btn-primary {
		background: #007bff;
	}
div#options_popup {
    top: 82%;
    left: 50%;
    bottom: 0;
    background: #fff;
    width: fit-content;
    border-radius: 5px;
    height: fit-content;
    transform: translateX(-50%);
    box-shadow: 0px 0px 4px -1px #000000;
}

div#options_popup .modal-content {
    border: none;
}

div#options_popup .modal-content .check__action {
    display: flex;
    align-items: center;
    justify-content: space-between;
}

div#options_popup .modal-content .check__action .selected__items {
    gap: 15px;
    display: flex;
    align-items: center;
}

div#options_popup .modal-content .check__action .selected__items p {
    margin: 0;
    font-size: 20px;
    white-space: nowrap;
}

div#options_popup .modal-content .check__action .selected__items .popup_ {
    padding: 7px 20px;
    overflow: hidden;
    background: burlywood;
}

div#options_popup .modal-content .check__action button.close {
    padding: 7px 20px;
    position: relative;
    font-size: 2.3125rem;
}

div#options_popup .modal-content .check__action button.close::before {
    content: "";
    top: 0;
    left: 0;
    width: 2px;
    height: 100%;
    position: absolute;
    background: #babfc7;
}
div#options_popup .modal-content .check__action span {
    padding: 23px 20px;
    cursor: pointer;
    white-space: nowrap;
}

div#options_popup .modal-content .check__action span:hover {
    background: #eeebeb;
}

div#options_popup .modal-content .check__action button.close:focus {
    outline: none;
}
	div#options_popup .modal-content .check__action span:active {
	    background: burlywood;
	}
	.childwrapper::-webkit-scrollbar {
	  width: 6px;
	}

	.childwrapper::-webkit-scrollbar-track {
	  box-shadow: inset 0 0 5px grey; 
	  border-radius: 10px;
	}
	 
	.childwrapper::-webkit-scrollbar-thumb {
	  background: #a2a3a5;
	  border-radius: 10px;
	}

	.childwrapper::-webkit-scrollbar-thumb:hover {
	  background: #696a6c; 
	}

	div#options_popup .modal-content .check__action button.close span:hover {
	    background: none;
	}
	/* .switch_animation{
	    animation: switch .5s ease-in-out;
	}

	@keyframes switch{
	    0%{
	        transform: translateY(60px);
	    }
	    
	    100%{
	        transform: translateY(0px);
	    }
	} */
    span.chat__icon {
        cursor: pointer;
    }

    .chat__popup {
        width: 0%;
        height: auto;
        position: relative;
        transition: all 0.5s ease;
    }

    .popup__container {
        width: 0%;
        right: 0;
        height: 100svh;
        overflow: hidden;
        position: absolute;
        background: #fff;
    }

    .open__modal {
        width: 50%;

    }

    .open__modal .popup__container {
        width: 50%;
    }

    .modal__body {
        display: flex;
        padding: 20px;
        border: 1px solid #dce3ea;
        border-top: none;
        height: 89vh;
        overflow: hidden;
        background: #fff;
    }

    span.heading.active:after {
        content: "";
        border-bottom: 3px solid #00adee;
        border-radius: 10px;
        position: absolute;
        height: 5px;
        width: 100%;
        left: 0;
        bottom: 0;
    }

    .open__modal {
    display: block;
    animation: slideLeft .5s ease-in;
}

.chat__popup {
    width: 0%;
    top: 0;
    width: -webkit-fill-available;
    height: 100svh;
    z-index: 99;
    height: auto;
    position: fixed;
    transition: all .5s ease;
}


@keyFrames slideLeft{
    0%{
        transform: translateX(100%);
    }
}

.breadCrumbs {
    display: flex;
    gap: 20px;
}

button.btn-close {
    border: none;
    background: transparent;
    font-size: 26px;
}

    span.heading {
        width: 110px;
    padding: 5px 10px;
    display: block;
    cursor: pointer;
    text-align: center;
    position: relative;
    font-size: 14px;
    }

    .head {
        gap: 11px;
        display: flex;
    }

    body {
        margin: 0;
    }

    /* * {
        transition: all .3s ease;
    } */

    .modal__head {
        padding: 20px 20px 0;
    padding-top: 0;
    background-color: #f5f9fc;
    border: 1px solid #d7dde5;
    }

    .chat {
        width: 100%;
    }

    .chat__input input {
        width: 90%;
        height: 40px;
        padding-left: 10px;
        border-radius: 10px;
        border: 1px solid #babfc7;
    }

    .chat__input input:focus-visible {
        outline: none;
    }

    .chat__input {
        display: flex;
        margin-top: 10px;
        align-items: center;
        justify-content: space-between;
    }
    .chat__field .from span {
        font-size: 12px;
        margin-right: 5px;
    }

    .chat__field .from span.mgs__content {
        font-size: 14px;
        box-shadow: 0px 0px 3px 2px #0000000f;
    margin-right: 5px;
    margin-top: 5px;
    border: 1px solid #00000f42;
    }
    .chat__input span {
        padding: 5px;
        cursor: pointer;
        width: 9%;
    text-align: center;
    background: #000;
    border-radius: 10px;
    height: 40px;
    margin-left: 1%;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    }

    .chat__input span:hover {
        color: #ffffff;
        border-radius: 6px;
        background: #000000;
    }

    .files {
        width: 100%;
        background: #f5f9fc;
        overflow-y: auto;
    }

    .log {
        width: 100%;
        overflow-y: auto;
    }
/* 
    .files.open {
        display: block;
        transform: translateX(0%);
    }

    .files.change {
        transform: translateX(-110%);
    }

    .log.open {
        transform: translateX(0);
    } */

    .chat.close {
        transform: translateX(-110%);
    }

    .chat__field {
        overflow-y: auto;
        border-bottom: 1px solid;
/*        height: 90%;*/
    }

    .from {
        display: flex;
        justify-content: flex-end;
        flex-direction: column;
        align-items: flex-end;
        margin-bottom: 5px;

        width: 80%;
    float: inline-end;
    }

    .to {
        display: flex;
        flex-flow: column;
        justify-content: end;
        align-items: flex-end;
    }

    .to span:nth-child(2) {
        text-align: end;
    }

    span.mgs__content {
        width: fit-content;
        background: #fff;
        padding: 10px 15px;
        border-radius: 10px;
    }

    .from span:nth-child(2) {
        margin-top: 5px;
        padding-left: 20px;
        width: fit-content;
    }

    .to span:nth-child(2) {
        margin-top: 5px;
        padding-right: 15px;
    }

    .chat__field::-webkit-scrollbar {
        display: none;
    }
    .table-responsive th, .table-responsive td {
        position: relative;
    }
    td {}

    .table-responsive td ul {
        padding: 10px 15px;
        list-style: none;
        position: absolute;
        border: .5px solid #babfc7;
        background: #fff;
        z-index: 5;
        border-radius: 5px;
        left: 13px;
        top: 93%;
    }

    .table-responsive td ul li {
        padding: 5px 15px;
        cursor: pointer;
        margin-bottom: 1px;
    }

    .table-responsive td ul li:hover {
        background: #fcfcfc;
    }

    .status_active {
        background: #31b131;
        width: 90%;
        display: flex;
        margin: auto;
        color: #fff;
        height: 30px;
        align-items: center;
        justify-content: center;
    }

    .table-responsive td ul li.inactive {
        background: #d10000;
        color: #fff;
    }

    .table-responsive td ul li.active {
        background: #31b131;
        color: #fff;
    }

    span.status {
        cursor: pointer;
        border-radius: 3px;
    }

    .status_inactive {
        background: #d10000;
        width: 100%;
        display: flex;
        margin: auto;
        color: #fff;
        height: 30px;
        padding: 0 5px;
        align-items: center;
        justify-content: center;
    }

/* 21-02-2024 SM Style Start*/
div#learnerModal p.title {
    font-size: 24px;
    font-weight: 600;
    margin: 10px 0;
}

div#learnerModal .grade__content .grade label, div#learnerModal .combo__content .combo label {
    font-size: 16px;
    width: 100%;
    display: block;
    font-weight: 500;
}

div#learnerModal .combo__content .combo label {
    width: 100%;
    display: block !important;
}

div#learnerModal .grade__content .grade select, div#learnerModal .combo__content .combo select {
    width: 100%!important;
    height: 40px;
    font-size: 14px;
    padding: 0 10px;
    border: 1px solid #ced4da;
    border-radius: 5px;
}

div#learnerModal .grade__content .grade, div#learnerModal .combo__content .combo {
    width: 100%;
    display: block !important;
}

div#learnerModal h5.modal__title {
    font-size: 26px;
    font-weight: 700;
}

div#learnerModal .learner {
    margin-top: 15px;
}

div#learnerModal table.dataTable thead th, div#learnerModal table.dataTable thead td {
    padding: 8px;
    font-size: 14px;
}
.learner__content {
    border: 1px solid #f0f0f0;
    padding: 5px;
}
div#learnerModal table.dataTable tbody th, div#learnerModal table.dataTable tbody td {
    padding: 8px !important;
    font-size: 14px;
}

div#learnerModal .btn-primary {
    margin: 0;
    background: #00a8e6!important;
    border: 1px solid #00a8e6;
    font-size: 12px;
    font-weight: 700;
}

div#learnerModal button.btn.btn-secondary {
    margin: 0;
    margin-right: 10px;
    background: #d10000;
    font-size: 12px;
    font-weight: 600;
    border: 1px solid #d10000;
}

div#learnerModal .btn__content {
    margin-top: 35px;
    gap: 60px;
}

.dz-image img {
    width: 100%;
    height: 100px;
    object-fit: contain;
}

.dropzone .dz-preview .dz-progress {
    display: none !important;
}

.dropzone .dz-message {
    text-align: center;
}

.dz-details .dz-size {
    display: none;
}

.dz-details .dz-filename {
    text-align: center;
    font-size: 12px;
    margin-top: 5px;
}

.dropzone .dz-preview {
    border: 1px solid #b8b6b6;
    padding: 5px;
    border-radius: 5px;
}

.dropzone .dz-message button.dz-button {
    padding: 10px;
    border-radius: 5px;
    background: #00adee;
    color: #fff;
    border: 1px solid #00adee;
}
.open::-webkit-scrollbar {
  width: 3px;
    border-radius: 5px;
}
 
.open::-webkit-scrollbar-track {
  box-shadow: inset 0 0 6px rgb(245 249 252);
border-radius: 5px;
}
 
.open::-webkit-scrollbar-thumb {
  background-color: #00adee;
border-radius: 5px;
}
div#learnerModal table.dataTable tbody tr td {
    border: none;
}
.card-body {
    max-width: 100%;
}
span.heading:before {
    content: "";
    position: absolute;
    height: 18px;
    width: 1px;
    right: -5px;
    bottom: 7px;
    background: #0000006b;
}
div#learnerModal table.dataTable thead th, div#learnerModal table.dataTable thead td {
    background: #00a8e6;
    color: #fff;
}
div#learnerModal table.dataTable tbody tr {
    cursor: pointer;
}

div#learnerModal table.dataTable tbody tr:hover {
    background: #e8f1f8;
}
div#learnerModal table {
    box-shadow: 0px 0px 3px 1px #1111111c;
}
span.parent_row {
    float: left;
}
/* 21-02-2024 SM Style End */
/* 26-02-2024 Start */
.eduviz-table tr.childrow.open {
    position: relative;
}

.eduviz-table tr.childrow::after {
    content: "";
    top: 50%;
    left: 0;
    width: 41%;
    z-index: 0;
    height: 14px;
    / position: absolute; /
    border-width: 0.5px;
    border-color: #0086c0;
    border-left-style: solid;
    border-bottom-style: solid;
    border-bottom-left-radius: 62px;
}

.eduviz-table .student_subdata {
    border: none;
    width: 88%;
    z-index: 5;
    border-spacing: 0;
    position: relative;
    margin: 0 0 0 auto;
    border-collapse: separate;
}

.eduviz-table .table-responsive th,.table-responsive td {
    height: 45px!important;
    text-align: center!important;
    position: relative
}

.eduviz-table span.editable {
    height: 30px;
    padding: 5px;
    display: block;
    cursor: pointer;
    margin-left: 35px;
    border-radius: 5px;
    width: fit-content;
    white-space: nowrap;
    border: .5px solid transparent
}

.eduviz-table span.editable:hover {
    border: .5px solid #babfc7
}

.eduviz-table table.table th {
    font-weight: 600
}

.eduviz-table tr.childrow {
    background: #fff!important
}

.eduviz-table .table-striped tbody tr {
    background: #f8f9fa
}

.eduviz-table input#sub_type {
    margin: auto;
    height: 30px;
    width: 100%
}


.eduviz-table .table-responsive td ul {
    padding: 10px 15px;
    list-style: none;
    position: absolute;
    border: .5px solid #babfc7;
    background: #fff;
    z-index: 9;
    border-radius: 5px;
    left: 0px;
    top: 93%
}

.eduviz-table .table-responsive td ul li {
    padding: 5px 15px;
    cursor: pointer;
    margin-bottom: 1px
}

.eduviz-table .table-responsive td ul li:hover {
    background: #fcfcfc
}

.eduviz-table .status_active {
    background: #31b131;
    width: 90%;
    display: flex;
    margin: auto;
    color: #fff;
    height: 30px;
    align-items: center;
    justify-content: center
}

.eduviz-table .table-responsive td ul li.inactive {
    background: #d10000;
    color: #fff
}

.eduviz-table .table-responsive td ul li.active {
    background: #31b131;
    color: #fff
}

.eduviz-table span.status {
    cursor: pointer;
    border-radius: 3px
}

.eduviz-table .status_inactive {
    background: #d10000;
    width: 90%;
    display: flex;
    margin: auto;
    color: #fff;
    height: 30px;
    align-items: center;
    justify-content: center
}

.eduviz-table span.angle-right {
    height: 25px;
    width: 25px;
    position: relative;
    display: block;
    border-radius: 5px;
    transition: all .3s ease-in-out;
    border: .5px solid #babfc7
}

.eduviz-table span.angle-right::after {
    position: absolute;
    content: '';
    width: 8px;
    height: 8px;
    border-width: 1px 0 0 1px;
    border-style: solid;
    border-color: #8d97ad;
    left: 26%;
    transform: rotate(134deg) translate(0,-50%);
    transform-origin: top;
    top: 49%;
    transition: all .3s ease-out
}

.eduviz-table span.angle-down {
    height: 25px;
    width: 25px;
    position: relative;
    display: block;
    border-radius: 5px;
    transition: all .3s ease-in-out;
    border: .5px solid #babfc7
}

.eduviz-table span.angle-down::after {
    position: absolute;
    content: '';
    width: 7px;
    height: 7px;
    border-width: 1px 0 0 1px;
    border-style: solid;
    border-color: #8d97ad;
    left: 38%;
    transform: rotate(-136deg) translate(0,-50%);
    transform-origin: top;
    top: 45%;
    transition: all .3s ease-out
}

.eduviz-table .instal__row {
    gap: 10px;
    display: flex;
    align-items: center
}

.eduviz-table a.installationtype {
    float: left;
    display: none
}

.eduviz-table table.parenttable {
    border-spacing: 0;
    border-collapse: separate
}

.eduviz-table th {
    border: solid 1px #babfc7;
    border-style: solid solid solid none;
    padding: 10px;
    border-bottom-width: 1px!important
}

.eduviz-table td {
    border: solid 1px #babfc7;
    border-style: none solid solid none;
    padding: 10px
}

.eduviz-table tr:first-child th:first-child {
    border-right: 0;
    border-top-left-radius: 5px;
    border-left: 5px solid #0086c0
}

.eduviz-table tr:first-child th:last-child {
    border-left: 0
}

.eduviz-table tr:first-child th:last-child {
    border-top-right-radius: 10px
}

.eduviz-table tr:last-child td:first-child {
    border-bottom-left-radius: 5px
}

.eduviz-table tr:last-child td:last-child {
    border-bottom-right-radius: 10px
}

.eduviz-table tr:first-child td {
    border-top-style: solid
}

.eduviz-table tr td:first-child {
    border-left-style: solid;
    border-top-style: none
}

.eduviz-table tr.parenttablecontent td:nth-child(1) {
    border-right: 0;
    border-left: 5px solid #0086c0
}

.eduviz-table .parenttable > tbody > tr.childrow td:nth-child(1) {
    border-left: 1px solid #0086c0
}

.eduviz-table table.childtable tr td:nth-child(1) {
    border-left: 5px solid #0086c0!important
}

.eduviz-table table.childtable tbody tr:nth-child(1) td {
    border-top-style: none
}

.eduviz-table table.parenttable th {
    border-bottom: .5px solid #babfc7
}

.eduviz-table button.btn-add {
    color: #fff;
    border: none;
    padding: 6px 20px;
    border-radius: 5px;
    margin: 0 auto 0 0;
    background: #0086c0
}

.eduviz-table .text-end {
    text-align: end;
    margin-right: 8px
}

.eduviz-table input.install_val {
    margin-left: 40px
}

.eduviz-table div#options_popup {
    top: 82%;
    left: 50%;
    bottom: 0;
    background: #fff;
    width: fit-content;
    border-radius: 5px;
    height: fit-content;
    transform: translateX(-50%);
    box-shadow: 0 0 4px -1px #000
}

.eduviz-table  div#options_popup .modal-content {
    border: none
}

.eduviz-table div#options_popup .modal-content .check__action {
    display: flex;
    align-items: center;
    justify-content: space-between
}

.eduviz-table div#options_popup .modal-content .check__action .selected__items {
    gap: 15px;
    display: flex;
    align-items: center
}

.eduviz-table div#options_popup .modal-content .check__action .selected__items p {
    margin: 0;
    font-size: 20px;
    white-space: nowrap
}

.eduviz-table div#options_popup .modal-content .check__action .selected__items .popup_ {
    padding: 7px 20px;
    overflow: hidden;
    background: #deb887
}

.eduviz-table div#options_popup .modal-content .check__action button.close {
    padding: 7px 20px;
    position: relative;
    font-size: 2.3125rem
}

.eduviz-table div#options_popup .modal-content .check__action button.close::before {
    content: "";
    top: 0;
    left: 0;
    width: 2px;
    height: 100%;
    position: absolute;
    background: #babfc7
}

.eduviz-table tr.childrow::after {
    content: "";
    top: 50%;
    left: 0;
    width: 82%;
    height: 14px;
    position: absolute;
    border-width: .5px;
    border-color: #0086c0;
    border-left-style: solid;
    border-bottom-style: solid;
    border-bottom-left-radius: 62px
}

.eduviz-table .installation__table tr.childrow {
    position: relative
}

.eduviz-table table.parenttable tr.parenttablecontent td:hover a.installationtype {
    display: inline
}

.eduviz-table table.parenttable tr.parenttablecontent td a.installationtype:active {
    background: #c1c1c1;
    border-radius: 5px
}

.eduviz-table table.parenttable tr.parenttablecontent td a.installationtype:active span:after {
    border-color: #fff
}

.eduviz-table tr.parenttablecontent td:nth-child(3) {
    border-left: 0
}

.eduviz-table table.parenttable thead tr:hover {
    background: none!important
}

.eduviz-table .installation__table tr.childrow:hover {
    background: none!important
}

.eduviz-table table.table td {
    border-top: 0
}

.eduviz-table .parenttable > tbody > tr.childrow td:nth-child(3) {
    border-left: 0
}

.eduviz-table table.childtable tbody tr td:nth-child(1) {
    border-right: 0
}

.eduviz-table table.childtable {
    width: 88%;
    z-index: 1;
    border-spacing: 0;
    position: relative;
    margin: 0 0 0 auto;
    border-collapse: separate
}

.eduviz-table div#options_popup .modal-content .check__action span {
    padding: 23px 20px;
    cursor: pointer;
    white-space: nowrap
}

.eduviz-table div#options_popup .modal-content .check__action span:hover {
    background: #eeebeb
}

.eduviz-table div#options_popup .modal-content .check__action button.close:focus {
    outline: none
}

.eduviz-table .installation__table tr:hover {
    background: #f2efef!important
}

.eduviz-table div#options_popup .modal-content .check__action span:active {
    background: #deb887
}

.eduviz-table .childwrapper::-webkit-scrollbar {
    width: 6px
}

.eduviz-table .childwrapper::-webkit-scrollbar-track {
    box-shadow: inset 0 0 5px grey;
    border-radius: 10px
}

.eduviz-table .childwrapper::-webkit-scrollbar-thumb {
    background: #a2a3a5;
    border-radius: 10px
}

.eduviz-table .childwrapper::-webkit-scrollbar-thumb:hover {
    background: #696a6c
}

.eduviz-table div#options_popup .modal-content .check__action button.close span:hover {
    background: none
}

.eduviz-table .switch_animation {
    animation: switch .5s ease-in-out
}

@keyframes switch {
    0% {
        transform: translateY(60px);
    }

    100% {
        transform: translateY(0px);
    }
}

.eduviz-table table.table td:nth-child(2) {
    text-align: left!important
}

.eduviz-table .childwrapper {
    max-height: 350px;
    overflow: auto;
}


.eduviz-table .card {
    background-color: #f5f9fc;
    padding: 21px;
    border: 1px solid #e4ebf3;
    border-radius: 3px;
    margin-top: 60px;
    padding-top: 0;
}
.eduviz-table tbody.parenttablebody tr td:nth-child(1) {
    border-right: 0;
    border-left: 5px solid #0086c0;
}
.eduviz-table tr.childrow.open .student_subdata tr td:nth-child(1) {
    border-right: 0;
    border-left: 5px solid #0086c0;
}
.eduviz-table .table-striped tbody tr:nth-of-type(odd) , .eduviz-table .table-striped thead tr {
    background: #f8f9fa;
}
.row.eduviz-table tbody.parenttablebody tr td:nth-child(2) span.parent_row {
    display: none;
}
.row.eduviz-table tbody.parenttablebody tr td:nth-child(2):hover span.parent_row {
    display: inline;
}

.row.eduviz-table span.disp_date {
        height: 30px;
        padding: 5px;
        display: block;
        cursor: pointer;
        margin-left: 25px;
        border-radius: 5px;
        width: fit-content;
        white-space: nowrap;
        border: 0.5px solid transparent;
}



.row.eduviz-table span.parent_row {
    height: 25px;
    width: 25px;
    position: relative;
    display: block;
    border-radius: 5px;
    transition: all .3s ease-in-out;
    border: 0.5px solid #babfc7;
    text-align: center;
    margin-top: 3px;
    cursor: pointer;
}

.rounded-image {
  position: relative;
}

.initials-overlay {
    display: grid;
    place-content: center;
    border-radius: 50%;
    background-color: #1382d5;
    color: #fff;
    width: 35px;
    height: 35px;
}


.user__profile {
    display: flex;
    align-items: center;
    gap: 7px;
}
.user_content {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 15px;
    padding: 10px 15px 0;
}
.mgs__time {
    display: flex;
    align-items: center;
    gap: 3px;
    font-size: 15px;
}
.user__action {
    display: flex;
    margin: 5px 0;
    border-top: 1px solid #babfc7;
    border-bottom: 1px solid #babfc7;
}
.user__action div {
    width: 50%;
    font-size: 15px;
    text-align: center;
    padding: 8px 0;
    cursor: pointer;
    transition: all 0.3s ease-in-out;
}
.user__action div:hover {
    background: #babfc7;
}
.chat.chat_section {
    border: 1px solid #babfc7;
    border-radius: 5px;
}
span.mgs__content {
    display: block;
    font-size: 13px;
}
.user__name {
    font-weight: 600;
    margin-bottom: 10px;
    color: #181b34;
    font-size: 12px;
}
.user__profile .table_content {
    font-size: 15px;
}
span.mgs__notify {
    display: block;
    width: 7px;
    height: 7px;
    margin-right: 3px;
    border-radius: 50%;
    background: #00ca72;
}
.user__action div:first-child{
    border-right: 1px solid #babfc7;
}
p.child_userName {
    font-weight: 600;
    margin-bottom: 3px;
    color: #181b34b5;
    font-size: 12px;
}
span.mgs__content  a {
    width: 100%;
    display: block;
    overflow: hidden;
    text-overflow: ellipsis;
}
span.mgs__content {
    overflow: hidden;
}
.childuser__action {
    display: flex;
    padding: 0 15px;
}
.childuser_content {
    display: flex;
    background: #f1f1f1;
}
.action__like:before {
    content: "\f353";
}
.user_like svg, .user_reply svg {
    width: 15px;
    font-size: 10px;
    height: 15px;
    margin-right: 3px;
    cursor: pointer;
}
.user_like, .user_reply {
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
}
.childuser__action div {
    padding: 0 10px;
    font-size: 14px;
}
.user_like:before {
    display: block;
    width: 1px;
    height: 100%;
}
.childuser__action .user_like:before {
    position: absolute;
    content: "";
    right: 0;
    width: 1px;
    height: 90%;
    background: #babfc7;
}
.childuser__action .user_like:after {
    position: absolute;
    content: "";
    left: 0;
    width: 1px;
    height: 90%;
    background: #babfc7;
}
.childuser__action .user_like svg {
    margin: 0;
}
.child__from {
    display: flex;
    padding: 0 15px;
    gap: 8px;
    margin-bottom: 14px;
}
.child__from .rounded-image {
    margin-top: 10px;
}
.child__mgs__content {
    background: #f1f1f1;
    border-radius: 7px;
    overflow: hidden;
    padding-bottom: 10px;
}
.child__mgs__content span.mgs__content {
    background: #f1f1f1;
}
.user__info {
    position: absolute;
    width: 300px;
    visibility: hidden;
    z-index: 9;
    background: #ffffff;
    border-radius: 5px;
    left: 100%;
    box-shadow: 0 4px 20px rgba(0,0,0,.3);
    top: 0;
    transform: translateX(-6%);
    transition: all 0.3s ease-in-out;
}
.user_details {
    padding: 10px 10px;
    border-bottom: 1px solid #babfc7;
}
.profile {
    display: flex;
    align-items: center;
    gap: 9px;
}
p.user__title {
    margin: 0;
    font-size: 17px;
    font-weight: 600;
    color: #181b34;
}
.details div {
    font-size: 15px;
    margin-bottom: 10px;
}
span.text__badge {
    font-size: 11px;
    background: #144393;
    color: #ffffff;
    padding: 5px 7px;
    border-radius: 6px;
}
.contact__detail {
    display: flex;
    padding: 10px;
    justify-content: center;
    gap: 6px;
    cursor: pointer;
}
.contact__detail i {
    margin-top: 4px;
}
.initials-overlay:hover + .user__info, .user__info:hover {
    visibility: visible;
    transform: translateX(0);
}
.user_details .initials-overlay {
    width: 55px;
    height: 55px;
}
.child__mgsss {
    margin-top: 20px;
}
.contact__content {
    position: relative;
}
.contact {
    position: absolute;
    visibility: hidden;
    background: #ffffff;
    display: flex;
    gap: 10px;
    padding: 15px 16px;
    width: 100%;
    top: 0;
    align-items: center;
    box-shadow: 0 4px 20px rgba(0,0,0,.3);
}
.contact__detail:hover + .contact__content .contact {
    visibility: visible;
}
.contact p {
    margin: 0;
    font-size: 15px;
}
.contact button {
    background: #0a7ae1;
    border: none;
    color: #ffffff;
    border-radius: 5px;
    font-size: 15px;
    padding: 3px 5px;
    margin-left: 10px;
}
.contact:hover {
    visibility: visible;
}

.child__from .table_content {
    display: none;
}

span.close_icon i {
    position: absolute;
    right: 7px;
    top: 50%;
    border: 1px solid #babfc7;
    visibility: hidden; 
    transform: translateY(-50%);
    width: 23px;
    height: 23px;
    background: #ffffff;
    border-radius: 5px;
    display: grid;
    place-content: center;
    cursor: pointer;
}

table#DataTables_Table_0 td:hover > .close_icon i {
    visibility: visible;
}

span.close_icon i:active {
    background: #141414e3;
    color: #ffffff;
}

div#options_popup .modal-content {
    margin-top: 0!important;
    padding: 0!important;
}

/* End */





</style>
<?php
	$games 		= isset($games) ? $games : '';
	$students 	= isset($students) ? $students : '';
?>
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/basic.min.css" />

<div class="row eduviz-table">
	<div class="col-12">
		<div class="card">
			<div class="card-body">
				<div class="table-responsive mt_20">
					<table class="table table-bordered table-striped datatables fullwidth text_left parenttable student_data p-0">
						<thead>
							<tr>
								<th><input type="checkbox" class="check_all"></th>
								<th>Date Of Birth</th>
								<th>Student Name</th>
								<th>Class</th>
								<th>Learner's</th>
								<th>Chat</th>
								<th>Files</th>
								<th>Checkbox</th>
								<th>Lock</th>
								<th>Status</th>
							</tr>
						</thead>
						<tbody class="parenttablebody">
						</tbody>
					</table>
				</div>

			</div>
		</div>
	</div>
</div>

            <!-- LEARNER Modal -->
            <div class="modal fade" id="learnerModal" tabindex="-1" role="dialog" aria-labelledby="learnerModalLabel"
                aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h5 class="modal__title">Learner Selector</h5>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                            </button>
                        </div>
                        <div class="modal-body">
                            <div class="filter">
                                <p class="title">Filter</p>
                                <div class="row">
                                <div class="col-md-6 grade__content d-flex justify-content-between">
                                    <div class="grade d-flex justify-content-between ">
                                        <label for="grade">Grade</label>
                                        <select name="" id="grade">
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6 combo__content d-flex justify-content-between">
                                    <div class="combo d-flex justify-content-between">
                                        <label for="combo">Class/ Combo</label>
                                        <select name="" id="combo">
                                        </select>
                                    </div>
                                </div>
                            </div>
                            </div>
                            <div class="learner">
                                <p class="title">Learners</p>
                                <div class="learner__content d-flex justify-content-between">
                                    <div class="learner__table">
                                        <table id="list_learners" class="table">
                                            <thead>
                                                <tr>
                                                    <th style="display: none;">id</th>
                                                    <th style="display: none;">grade</th>
                                                    <th style="display: none;">class</th>
                                                    <th>Name/Surename</th>
                                                    <th>Gender</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="learner__btns">
                                        <div class="btn__content">
                                            <div class="d-grid">
                                                <button id="add" class="btn btn-primary">Add <i style="margin-left: 10px;" class="fa-solid fa-arrow-right"></i></button>
                                                <button id="add_all" class="btn btn-primary">Add All <i style="margin-left: 10px;" class="fa-solid fa-right-from-bracket"></i></button>
                                            </div>
                                            <div class="d-grid">
                                                <button id="remove" class="btn btn-secondary">Remove</button>
                                                <button id="remove_all" class="btn btn-secondary">Remove All</button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="learner__table">
                                        <table id="edit_learners"  class="table">
                                            <thead>
                                                <tr>
                                                    <th style="display: none;">id</th>
                                                    <th style="display: none;">grade</th>
                                                    <th style="display: none;">class</th>
                                                    <th>Name/Surename</th>
                                                    <th>Gender</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="save_learners">Save changes</button>
                        </div>
                    </div>
                </div>
            </div>

<div id="options_popup" class="modal" style="display: none;">
    <div class="modal-content">
		<div class="check__action">
			<div class="selected__items">
				<div class="popup_">
					<h1 class="modal-title" id="options_popupLabel">1</h1>
				</div>
				<p class="">Items selected</p>
			</div>
			<span id="duplicate">Duplicate</span>
			<span id="delete">Delete</span>
			<!-- <button type="button" class="close" id="close_option"  data-dismiss="modal" aria-label="Close">
				<span aria-hidden="true">×</span>
			</button> -->
		</div>
    </div>
</div>   
<div class="chat__popup" id="chat__popup">
    <div class="popup__container">
        <div class="modal__head">
            <button class="btn-close" id="closeLearner">
                <i class="fa-solid fa-xmark"></i>
            </button>
            <div class="head">
                <span class="heading chat_open" onclick="chat()">Chat</span>
                <span class="heading files_open" onclick="files()">Files</span>
                <span class="heading log_open" onclick="logActivity()">Activity Log</span>
            </div>
        </div>
        <div class="modal__body">

            <div class="chat chat_section" id="chat">
               
                  
                <div class="chat__field" id="chatField">
                </div>

                <div class="chat__input">
                        <input type="text" placeholder="Type a message" id="userInput">
                        <span onclick="sendMessage()"><i class="fa-solid fa-angles-right"></i></span>
                </div>
            </div>
          
            <div class="files file_section" id="files">
              
                <form action="<?php echo base_url(); ?>admin/administration/eduviz/do_upload" class="dropzone" id="myDropzone">
                        <input type="hidden" name="id" id="uploadId" value="">
                </form>
            </div>

            <div class="log log_section" id="log">
                <table id="log_table"  class="table">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>         

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js"></script>

<!-- ADDED BY 02-02-2024 -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.4/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<!-- Include jQuery UI -->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/dropzone/5.9.3/dropzone.min.js" ></script>

<script>
    Dropzone.options.myDropzone = {
        paramName: "file", // The name that will be used to transfer the file
        maxFilesize: 2, // MB
        dictDefaultMessage: "Drop files here or click to upload",
        acceptedFiles: ".jpeg,.jpg,.png,.gif",
        init: function() {
            this.on("addedfile", function(file) {
                // Do something when a file is added
                // console.log(file)
            });

            this.on("success", function(file, response) {
                var resData = JSON.parse(response);
                files_total++;
                var table_id = resData.id;
                var file_count = resData.count;
                console.log("File uploaded successfully:", table_id);
                var spanElement = $('#file'+table_id).text('('+file_count+')');
            });

            this.on("queuecomplete", function() {
                
                uploadfilecount();
                files_total = 0;
            });
        }
    };



</script>   
<script type="text/javascript">
	var table 		= $('.student_data').DataTable({
                            "sort": false,
                            "paging": false,
                        });
	var id  		= '';
	var type  		= '';
	var date_id  	= '';
	var select_id 	= [];
    var sel_sub_id  = [];
    var parent_id   = '';
    var files_total = 0;
	var games 		= <?php echo json_encode($games); ?>;
	var students 	= <?php echo json_encode($students); ?>;
	var tempSelectedObj = '';
	var currentItem = '';
    var list_table = $('#list_learners').DataTable({
                        "sort": false,
                        "searching" : false,
                        "paging"     : false,
                        "info"       : false,
                    });
    var edit_table = $('#edit_learners').DataTable({
                        "sort": false,
                        "searching" : false,
                        "paging"     : false,
                        "info"       : false,
                    });
    var log_table = $('#log_table').DataTable({
                        "sort": false,
                        "searching" : false,
                        "paging"     : false,
                        "info"       : false,
                    });

	$(document).ready(function() {
        var table_val   = '';
		datatable(table_val);
		toastr.options = {
		  "closeButton": true,
		  "newestOnTop": true,
		  "progressBar": true,
		  "positionClass": "toast-top-center",
		  "preventDuplicates": false,
		  "onclick": null,
		  "showDuration": "3000",
		  "hideDuration": "1000",
		  "timeOut": "5000",
		  "extendedTimeOut": "1000",
		  "showEasing": "swing",
		  "hideEasing": "linear",
		  "showMethod": "fadeIn",
		  "hideMethod": "hide"
		}
		setTimeout(function() {

			date_icon_clickfunction();
		    
			
		}, 1000);
	});

    // $(document).on('keyup', '#DataTables_Table_0_filter input[type="search"]', function() {
    //     console.log('this');
    //     table.search(this.value).draw();
    // });
    $(document).on('keyup', '#DataTables_Table_0_filter input[type="search"]', function() {
        var searchValue = this.value; // Convert search value to lowercase for case-insensitive search
        datatable(searchValue);
    });


    function datatable(search)
    {   

        

        $.ajax({
            url  : '<?php echo base_url(); ?>admin/administration/eduviz/DTeduviz',
            type : 'POST',
            data : {search},
            success: function(data) {
                var resData = JSON.parse(data);
                var datas   = resData.data;
                table.clear().draw();
                var i = 0;
                $.each(datas, function(index, value) {
                    table.row.add([
                        value.check,
                        value.dob,
                        value.student,
                        value.games,
                        value.learners,
                        value.chat,
                        value.files,
                        value.checkbox,
                        value.lock,
                        value.status
                    ]).draw();
                    i++;
                    if (value.id !== undefined) {
                        $('select#student'+value.id).select2().on('select2:open', handleSelect2Open);
                        $('select#games'+value.id).select2().on('select2:open', handleSelect2Open);
                        $("#startdate"+value.id).datepicker({
                            changeMonth: true,
                            changeYear: true,
                            dateFormat: 'yy-mm-dd', 
                            showButtonPanel: true,
                            buttonText: "Today",
                            monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                            beforeShow: function (input, inst) {
                              // Add a custom button with the 'today-button' class
                                date_id         = $(input).attr('id');
                                id              = $(input).data('id');
                                console.log(id);
                                var buttonPane  = $(this).datepicker('widget').find('.ui-datepicker-buttonpane');
                                var todayButton = $('<button type="button" class="ui-datepicker-current ui-state-default ui-priority-secondary ui-corner-all today-button">Today</button>');
                            }

                        });
                    }
                });
                $('.student_data tbody').on('click', 'span.parent_row', function() {
                    id      = $(this).data('id');
                    var tr  = $(this).closest('tr');
                    var row = table.row(tr);
                    if (row.child.isShown()) {
                        // This row is already open - close it
                        row.child.hide();
                        tr.removeClass('shown');
                    } else {
                        // Open this row
                        var child_row = row.child(format(row.data())).show();
                        tr.addClass('shown');
                        $('#subtable'+id).parent().closest('tr').addClass('childrow open');
                    }
                });
                function format(d) {

                    var sub_table = '<div class="childwrapper" style="max-height: 350px;overflow: auto;"> <table id="subtable'+id+'" class="student_subdata " cellpadding="5" cellspacing="0" border="0" style="padding-left:50px;">' +
                                '<thead>'+
                                    '<tr>'+
                                        '<th><input type="checkbox" data-id="'+id+'" class="check_all_sub"></th>'+
                                        '<th>Name</th>'+
                                        '<th>Type</th>'+
                                        '<th>Status</th>'+
                                    '</tr>'+
                                '</thead>' +
                                '<tbody></tbody>' +
                                '</table></div>';
                    $.ajax({
                        url: '<?php echo base_url(); ?>admin/administration/eduviz/DTeduviz_sub',
                        type: 'POST',
                        data: {id},
                        success: function(response) {
                            var resData = JSON.parse(response);
                            var htmlContent = '';

                            resData.forEach(function(item) {
                                htmlContent += '<tr>' +
                                    '<td>' + item.check +'</td>' +
                                    '<td>' + item.student + '</td>' +
                                    '<td>' + item.type + '</td>' +
                                    '<td>' + item.status + '</td>' +
                                    '</tr>';
                            });

                            $('#subtable' + id + ' tbody').html(htmlContent);
                            $('.student_sub').select2().on('select2:open', handleSelect2Open);

                        },
                    });

                    return sub_table;

    
                }
                table.rows().every(function (index) {
                // Get the row node
                    var rowNode = this.node();
                    
                    // Find and initialize Select2 for select dropdowns in the row
                    
                    // $(rowNode).find('select.game0').select2();
                    
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching images: ' + error);
            }
        });
    }

    $(document).on('click', '.learners', function(){
                id      = $(this).data('id');
                var data ={ id: id}
                options();
                learners(data);
                edit_learners();
            })

    function uploadfilecount()
    {   
        var data = {
                        id : id,
                        count : files_total
                    };
        if (files_total > 0) {
            $.ajax({
                type: 'POST',
                url: '<?php echo base_url()."admin/administration/eduviz/upload_filecount"; ?>',
                data: data,
                success: function(response) {

                }
            });
        }            
        
    }

    function add_subitem(val)
    {
        parent_id           = $(val).data('id');
        var student_drop    = <?php echo json_encode(form_dropdown('students', $students, '','id="student" class="select2 student_sub" data-parent="" data-id=""')); ?>;
        var type            = '<span class="disp_type displaynone" onclick="disp_type(this)"></span><span class="input_type"><input type="text" data-parent="" data-id="" value="" onkeyup="eventhandler(this,event)" onblur="typeonblur(this,event)" ></span>';
        var last  = '#subtable' + parent_id + ' tbody tr:last';
        $(last).remove();
        htmlContent = '<tr>' +
                                    '<td></td>' +
                                    '<td>' + student_drop + '</td>' +
                                    '<td>' + type + '</td>' +
                                    '<td></td>' +
                                    '</tr>';

        $('#subtable' + parent_id + ' tbody').append(htmlContent);
        $('.student_sub').select2().on('select2:open', handleSelect2Open);
    }

    $(document).on('change','.student_sub', function(){
        var value   = $(this).find(":selected").text();
        type        = $(this).attr('id');
        id          = $(this).data('id'); 
        var parent  = $(this).data('parent');
        if(parent == ""){
            parent  = parent_id;
        }
        var tdelement   = $(this).closest('td');
        var input       = tdelement.find('.disp_student');
        var parentSpan  = $(this).closest('input_student');
        input.html(value);
        input.removeClass('displaynone');
        parentSpan.addClass('displaynone'); 
        var data = {
                        parent    : parent_id,
                        select_id : id,
                        student   : value

                    }
        add_newsub_item(data, function(return_id) {
            if (id == '') {
                var add_val = { 
                                update_id : return_id,
                                id : parent
                                }
                add_subrow(add_val,parent);
            }
        }); 
        
    });
    function handleKeyPress(val,event,type){
        var tdelement       = val.closest('td');
        var span            = tdelement.querySelector('.disp_type');
        id                  = val.dataset.id; 
        var parent          = val.dataset.parent;
        if(parent == ""){
            parent  = parent_id;
        }
        var data = {
                        parent      : parent,
                        select_id   : id,
                        type        : val.value

                    }
        add_newsub_item(data, function(return_id) {
            if (id == '') {
                var add_val = { 
                                update_id : return_id,
                                id : parent
                                }
                add_subrow(add_val,parent);
            }
        }); 
        setTimeout(function () {
            handleKeyPressCalled = false;
            prevententerkey      = true;

        }, 1000);
    

    }
    function add_subrow(id,parent)
    {
        var last  = '#subtable' + parent + ' tbody tr:last';
        $(last).remove();
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/DTeduviz_sub"; ?>',
            data: id,
            success: function(response) {
                var resData = JSON.parse(response);
                
                var htmlContent = '';

                resData.forEach(function(item) {
                    htmlContent += '<tr>' +
                        '<td>' + item.check +'</td>' +
                        '<td>' + item.student + '</td>' +
                        '<td>' + item.type + '</td>' +
                        '<td>' + item.status + '</td>' +
                        '</tr>';
                });

                $('#subtable' + parent + ' tbody').append(htmlContent);
            }
        });   
    }

    function add_sub_row(id)
    {
        
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/DTeduviz_sub"; ?>',
            data: id,
            success: function(response) {
                var resData = JSON.parse(response);
                
                resData.forEach(function(item) {
                    if (item.id !== '') {
                        var last  = '#subtable' + item.id + ' tbody tr:last';
                        $(last).remove();
                        htmlContent = '<tr>' +
                            '<td>' + item.check +'</td>' +
                            '<td>' + item.student + '</td>' +
                            '<td>' + item.type + '</td>' +
                            '<td>' + item.status + '</td>' +
                            '</tr>'+
                            '<tr>' +
                            '<td></td>' +
                            '<td><span id="editable" data-id="'+ item.id +'" onclick="add_subitem(this)">+Add new</span></td>' +
                            '<td></td>' +
                            '<td></td>' +
                            '</tr>';
                        $('#subtable' + item.id + ' tbody').append(htmlContent);
                    }
                    
                });

                // $('#subtable' + parent + ' tbody').append(htmlContent);
            }
        });   
    }

    function add_newsub_item(data, callback)
    {   
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/update_sub"; ?>',
            data: { data },
            success: function(response) {
                callback(response);
            }
        });
    }
    

    $(document).on('click','.check_all_sub', function(){
        var check_id    = $(this).data('id');
        console.log(check_id);
        if($(this).prop('checked') == true){
            $('#subtable' + check_id + ' input.check_sub_type').prop('checked', true);
            // $('.check_sub_type').prop('checked',true);
        }else{
            $('#subtable' + check_id + ' input.check_sub_type').prop('checked', false);
            // $('.check_sub_type').prop('checked',false);
        }
        checkbox();
    });

    $('.check_all').on('click', function(){
        if($(this).prop('checked') == true){
            $('.check_install_type').prop('checked',true);
        }else{
            $('.check_install_type').prop('checked',false);
        }
        checkbox();
    });

    $(document).on('click', '.check_install_type', function() {
        checkbox();
    });

    $(document).on('click', '.check_sub_type', function() {
        checkbox();
    });

    function checkbox()
    {
        var arr     = [];
        select_id   = [];
        sel_sub_id  = [];
        $('.student_data input[class="check_install_type"]').each(function(){
            if($(this).prop('checked') == false){
                arr.push(false);
            }else{
                arr.push(true);
                select_id.push($(this).data('id'))
            }
        })

        $('.student_subdata input[class="check_sub_type"]').each(function(){
            if($(this).prop('checked') == false){
                arr.push(false);
            }else{
                arr.push(true);
                sel_sub_id.push($(this).data('id'))
            }
        })

        if(!arr.includes(true)){
            $('#options_popup').hide();
        }else{
            $('#options_popup').show();
        }
        if(arr.includes(false)){
            $('.check_all').prop('checked',false);
        }else {
            $('.check_all').prop('checked',true);
        }
        if (select_id.length > 0){
            $('#options_popupLabel ').html(select_id.length);
        }else{
            $('#options_popupLabel ').html(sel_sub_id.length);
        }
        
    }


    function disp_date(val){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_date');
        var input_field     = tdelement.querySelector('.input_date input');
        var close           = tdelement.querySelector('.close_icon'); 
        
        input.classList.remove('displaynone');
        val.classList.add('displaynone');
        close.classList.add('displaynone');
        setTimeout(function() {
            input_field.focus();
        }, 0);
    }

    function disp_student(val){
        // console.log('disp_student');
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_student');
        var close           = tdelement.querySelector('.close_icon');
        var input_field     = tdelement.querySelector('.input_student .select2-container .select2-selection'); 
        var student_class   = tdelement.querySelector('.input_student .student');
        var student_id      = student_class.id;
        // var select_field    = tdelement.querySelector('.select2-selection.select2-selection--single');
        // console.log(input_field);
        $('#'+student_id).select2('open');
        input.classList.remove('displaynone');
        val.classList.add('displaynone');
        close.classList.add('displaynone');
        // select_field.focus();
        // $('.select2-container').click();
        setTimeout(function() {
            input_field.focus();
            // console.log('Focused');
        }, 1000);
    }

    function disp_type(val){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_type');
        var input_field     = tdelement.querySelector('.input_type input'); 
        input.classList.remove('displaynone');
        val.classList.add('displaynone');
        input_field.setAttribute('tabindex', '0');
        setTimeout(function() {
            input_field.focus();
        }, 1000);
    }

    var handleKeyPressCalled 	= false;
	var prevententerkey  		= false;   

    function typeonblur(val,event){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_type');
        var display_date    = tdelement.querySelector('.disp_type');
        var span_value      = display_date.innerHTML; 
        if (!handleKeyPressCalled) {
				if(val.value !== '' && (span_value !== val.value)){
					console.log('helo');
					handleKeyPress(val,event,1);
                    input.classList.add('displaynone');
                    display_date.classList.remove('displaynone');
                    display_date.innerHTML = val.value;

				}else{
                    input.classList.add('displaynone');
                    display_date.classList.remove('displaynone');
				}
		}
        
    }

    function eventhandler(val,event){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_type');
        var display_date    = tdelement.querySelector('.disp_type');
        var span_value      = display_date.innerHTML;   
        if (event.key == 'Enter' && val.value !== '' && (span_value !== val.value) && prevententerkey  == false) {
            event.preventDefault();

            handleKeyPressCalled = true;
            prevententerkey      = true;

            handleKeyPress(val,event,2);
            input.classList.add('displaynone');
            display_date.classList.remove('displaynone');
            display_date.innerHTML = val.value;
        }else if (event.key == 'Enter') {
            input.classList.add('displaynone');
            display_date.classList.remove('displaynone');
        }
    }


    function disp_game(val){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_games');
        var close           = tdelement.querySelector('.close_icon');
        var input_field     = tdelement.querySelector('.input_games select'); 

        var game_class      = tdelement.querySelector('.input_games .game');
        var game_id         = game_class.id;
        $('#'+game_id).select2('open');

        input.classList.remove('displaynone');
        val.classList.add('displaynone');
        close.classList.add('displaynone');
        setTimeout(function() {
            input_field.focus();
        }, 1000);
    }

    function eventonblur(val,event){
        var tdelement       = val.closest('td');
        var input           = tdelement.querySelector('.input_date');
        var display_date    = tdelement.querySelector('.disp_date');
        var close           = tdelement.querySelector('.close_icon');
        input.classList.add('displaynone');
        display_date.classList.remove('displaynone');
        close.classList.remove('displaynone');
        
    }
    var focusvalue = false;
    $(document).on('focus', '.select2-search__field', function(){
        focusvalue = true;
    })

    $(document).on('click', '.select2-container', function(){
        console.log('click')
        var input = $('.select2-search__field');
        input.focus();
            
    })

    $(document).on('blur', '.select2-container', function(){
        var tdelement       = $(this).closest('td');
        var input           = tdelement.find('.input_games');

        if (input.length != '0') {
            var display_date    = tdelement.find('.disp_games');
            var close           = tdelement.find('.close_icon');
        }else {
            var input           = tdelement.find('.input_student');
            var display_date    = tdelement.find('.disp_student');
            var close           = tdelement.find('.close_icon');  
        }
        setTimeout(function(){
            if (!focusvalue) {
                input.addClass('displaynone');
                display_date.removeClass('displaynone');
                close.removeClass('displaynone');
            }
            focusvalue = false;
        }, 1000);
        
    })

    $(document).on('click', '.fa-xmark', function(){

        var this_id     = $(this).data('id');
        var this_type   = $(this).data('type');
        var data        =   {
                            id      : this_id,
                            type    : this_type   
                        }
        var tdelement   = $(this).closest('td');
        var close_span          = tdelement.find('.close_icon');
        close_span.addClass('displaynone');
        
        if (this_type == 'date') {
            var input           = tdelement.find('.input_date');
            var display_date    = tdelement.find('.disp_date');
        }else if (this_type == 'student') {
            var input           = tdelement.find('.input_student');
            var display_date    = tdelement.find('.disp_student');
        }else if (this_type == 'games') {
            var input           = tdelement.find('.input_games');
            var display_date    = tdelement.find('.disp_games');
        }
        input.addClass('displaynone');
        display_date.removeClass('displaynone');
        display_date.html('<i class="fas fa-plus-circle"></i>');
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/update_empty',
            type: 'POST',
            data: data,
            success: function(data) {
                
            },
            error: function(xhr, status, error) {
                console.error('Error fetching images: ' + error);
            }
        });
    })

    function capitalizeFirstLetter(string) {
        return string.charAt(0).toUpperCase() + string.slice(1);
    }

    $(document).on('keyup','input.select2-search__field',function (e) {
            
            if (e.keyCode == 13) {
                var newValue        = $(this).val();
                var new_name        = capitalizeFirstLetter(newValue)
                
                

                var newOpt = $('<option>')
                    .val(new_name)
                    .text(new_name);

                $(tempSelectedObj)
                    .append(newOpt);

                $(tempSelectedObj)
                    .val(new_name)
                    .select2('close');
                    // console.log('type'+type);
                if (type.indexOf('student') !== -1) {
                    var tdelement       = $('#student'+id).closest('td');
                    var input           = tdelement.find('.input_student');
                    var display_date    = tdelement.find('.disp_student');
                    var data = {
                        select_id : id,
                        student   : new_name
                    }
                }else {
                    var tdelement       = $('#games'+id).closest('td');
                    var input           = tdelement.find('.input_games');
                    var display_date    = tdelement.find('.disp_games');
                    var data = {
                        select_id : id,
                        games     : new_name
                    }
                }
                input.addClass('displaynone');
                display_date.removeClass('displaynone');
                display_date.html(new_name);
                add_name(newValue);
                add_new_item(data, function(return_id) {}); 
                if (id == '') {
                    var add_val = { id : return_id}
                    add_row(add_val);
                }  
            }
            // alert('hi');
    })

    $(document).on('change','.startdate', function(){
        var value   = $(this).val();
        id          = $(this).data('id');

        var date        = new Date(value);
        var monthNames  = ["Jan", "Feb", "Mar", "Apr", "May", "Jun",
                  "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"];
        var day         = date.getDate(); 
        var monthId     = date.getMonth();
        var year        = date.getFullYear();
        var curr_year   = new Date().getFullYear();
        var month       = monthNames[monthId];
        if (curr_year == year) {
            var display_date = day + " " + month;
        }else{
            var display_date = day + " " + month+", "+year;
        }
        
        var tdelement   = $(this).closest('td');
        var input       = tdelement.find('.disp_date');
        var close       = tdelement.find('.close_icon');
        var parentSpan  = $(this).closest('span.input_date');

        input.html(display_date);
        input.removeClass('displaynone');
        close.removeClass('displaynone');
        parentSpan.addClass('displaynone'); 

        $('#fa'+id+', #cir'+id).hide();
        var data    =   {
                            select_id : id,
                            date      : value   
                        }
        add_new_item(data, function(return_id) {
            // console.log('return: ' + return_id);
            if (id == '') {
                var add_val = { id : return_id}
                add_row(add_val);
            }
        });
        
        
    });

    $(document).on('change','.student', function(){
        console.log('student_data')
        var value   = $(this).find(":selected").text();
        type        = $(this).attr('id');
        id          = $(this).data('id'); 
        var tdelement   = $(this).closest('td');
        var input       = tdelement.find('.disp_student');
        var close       = tdelement.find('.close_icon');
        var parentSpan  = $(this).closest('.input_student');
        input.html(value);
        input.removeClass('displaynone');
        close.removeClass('displaynone');
        parentSpan.addClass('displaynone'); 
        var data = {
                        select_id : id,
                        student   : value

                    }
        add_new_item(data, function(return_id) {
            if (id == '') {
                var add_val = { id : return_id}
                add_row(add_val);
            }
        }); 
        
    });
    $(document).on('change','.game', function(){

        console.log('varu')
        var value   = $(this).find(":selected").text();
        type        = $(this).attr('id');
        id          = $(this).data('id'); 
        var tdelement   = $(this).closest('td');
        var input       = tdelement.find('.disp_games');
        var close       = tdelement.find('.close_icon');
        var parentSpan  = $(this).closest('.input_games');
        input.html(value);
        input.removeClass('displaynone');
        close.removeClass('displaynone');
        parentSpan.addClass('displaynone'); 
        console.log(parentSpan);
        var data = {
                        select_id : id,
                        games     : value

                    }
        add_new_item(data, function(return_id) {
            if (id == '') {
                var add_val = { id : return_id}
                add_row(add_val);
            }
        }); 
    });

    function add_row(id)
    {
        var lastRow = table.row(':last'); 
        lastRow.remove().draw();
        console.log(id);
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/DTeduviz"; ?>',
            data: id,
            success: function(response) {
                var resData = JSON.parse(response);
                var datas   = resData.data;
                
                $.each(datas, function(index, value) {
                    table.row.add([
                        value.check,
                        value.dob,
                        value.student,
                        value.games,
                        value.learners,
                        value.chat,
                        value.files,
                        value.checkbox,
                        value.lock,
                        value.status
                    ]).draw();
                    if (value.id !== undefined) {
                        $('select#student'+value.id).select2().on('select2:open', handleSelect2Open);
                        $('select#games'+value.id).select2().on('select2:open', handleSelect2Open);
                        $("#startdate"+value.id).datepicker({
                            changeMonth: true,
                            changeYear: true,
                            dateFormat: 'yy-mm-dd', 
                            showButtonPanel: true,
                            buttonText: "Today",
                            monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
                            beforeShow: function (input, inst) {
                              // Add a custom button with the 'today-button' class
                                date_id         = $(input).attr('id');
                                id              = $(input).data('id');
                                console.log(id);
                                var buttonPane  = $(this).datepicker('widget').find('.ui-datepicker-buttonpane');
                                var todayButton = $('<button type="button" class="ui-datepicker-current ui-state-default ui-priority-secondary ui-corner-all today-button">Today</button>');
                            }

                        });
                    }
                });
            }
        });   
    }

    function add_name(value)
    {
        var data = {
                        category  : type,
                        value     : value
                    }
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/update_name"; ?>',
            data: { data },
            success: function(response) {
            }
        });     
    }

    function add_new_item(data, callback)
    {   
        $.ajax({
            type: 'POST',
            url: '<?php echo base_url()."admin/administration/eduviz/update"; ?>',
            data: { data },
            success: function(response) {
                // console.log('res'+response);
                callback(response);
            }
        });
    }

    $(document).on('click', 'tr', '#list_learners tbody', function() {
        list_table.$('tr.selected').removeClass('selected');

        list_table.$(this).addClass('selected');

        var rowData = list_table.row(this).data();
    });

    $(document).on('click', '#add', function(){
        var selectedRows = [];
        $('#list_learners tbody tr').each(function() {
            if ($(this).hasClass('selected')) {
                var rowData = list_table.row(this).data();
                selectedRows.push(rowData);
            }
        });
        add_function(selectedRows);
    })

    $(document).on('click', '#add_all', function(){
        var selectedRows = [];
        $('#list_learners tbody tr').each(function() {
                var rowData = list_table.row(this).data();
                selectedRows.push(rowData);
        });
        add_function(selectedRows);
    })

    function add_function(selectedRows){
        var data_id = edittable();
        selectedRows.forEach(function(rowData) {
            if (!data_id.includes(rowData[0])) {
                edit_table.row.add([
                    rowData[0],
                    rowData[1],
                    rowData[2],
                    rowData[3],
                    rowData[4]
                ]).draw(false); 
            }
            
        });    
        edit_table.columns([0, 1, 2]).visible(false); 
    }
    function edittable(){
        var idValues = edit_table.column(0).data().toArray();
        return idValues;
    }

    $(document).on('click', 'tr', '#edit_learners tbody', function() {
        edit_table.$('tr.selected').removeClass('selected');

        edit_table.$(this).addClass('selected');

        var rowData = edit_table.row(this).data();
    });

    $(document).on('click', '#remove', function(){
        $('#edit_learners tbody tr').each(function() {
            edit_table.row('.selected').remove().draw();
        });
    
    });

    $(document).on('click', '#remove_all', function(){
        edit_table.clear().draw();
    
    });

    $(document).on('click', '#save_learners', function(){
        var edittable_data = edit_table.rows().data().toArray();
        var data = {
                        select_id : id,
                        data      : edittable_data   
                    }
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/save_learners',
            type: 'POST',
            data: data,
            success: function (response) {
                $('#learnerModal').modal('hide');
            }
        }); 
    })

    $(document).on('change','#grade, #combo', function(){
        var grade_val = $('#grade').val();
        var combo_val = $('#combo').val();
        var data  = {
                        id    : id,
                        grade : grade_val,
                        combo : combo_val
                    };
        learners(data);
    });


    function learners(data){
        
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/learners',
            type: 'POST',
            data: data,
            success: function (response) {
                list_table.clear().draw();
                var resData = JSON.parse(response);
                resData.forEach(function(item) {
                    list_table.row.add([
                        item.id,
                        item.grade,
                        item.class,
                        item.name,
                        item.gender
                    ]);
                });
                list_table.draw();
                list_table.columns([0, 1, 2]).visible(false); 
            },
            error: function(xhr, status, error) {
                console.error('Error loading data:', error);
            }
        }); 
    }

    function edit_learners(){
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/edit_learners',
            type: 'POST',
            data: {id:id},
            success: function (response) {
                edit_table.clear().draw();
                var resData = JSON.parse(response);
                resData.forEach(function(item) {
                    edit_table.row.add([
                        item.id,
                        item.grade,
                        item.class,
                        item.name,
                        item.gender
                    ]);
                });
                edit_table.draw();
                edit_table.columns([0, 1, 2]).visible(false); 
            },
            error: function(xhr, status, error) {
                console.error('Error loading data:', error);
            }
        }); 
    }

    function options(){
        $('#grade').empty();
        $('#combo').empty();
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/options',
            type: 'POST',
            data: {id:id},
            success: function (response) {
                var resData = JSON.parse(response);
                console.log(resData);
                var grade   = resData.grade;
                var class_data   = resData.class;
                $('#grade').append('<option value="">Select Grade</option>');
                $('#combo').append('<option value="">Select Class</option>');
                grade.forEach(function(item){
                    $('#grade').append('<option value="'+item.grade+'">Grade '+item.grade+'</option>');
                });
                class_data.forEach(function(item){
                    $('#combo').append('<option value="'+item.class+'">'+item.class+'</option>');
                });
            }
        }); 
    }

    function status(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_status');
        ulist.style.display = 'block';
        ulist.tabIndex      = 0;
        ulist.focus();
    }

    function status_sub(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_substatus');
        ulist.style.display = 'block';
        ulist.tabIndex      = 0;
        ulist.focus();
    }

    function status_toggle(val){
        val.style.display = 'none';
    }

    function update_substatus(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_substatus');
        var span            = tdelement.querySelector('.status');
        var data            = {
                                parent      : ulist.dataset.parent,
                                select_id   : ulist.dataset.id,
                                status      : val.value
                              }

        var res     = add_newsub_item(data, function(return_id) {}); 
        if(val.value == 1){
            span.classList.remove('status_inactive');

            if(!span.classList.contains('status_active')){
                span.classList.add('status_active');
            }

            span.innerHTML  = "Active";
        }else if(val.value == 0){
            span.classList.remove('status_active');

            if(!span.classList.contains('status_inactive')){
                span.classList.add('status_inactive');
            }

            span.innerHTML  = "Inactive";
        }
        ulist.style.display = "none";      

    }

    function update_status(val){
        var tdelement       = val.closest('td');
        var ulist           = tdelement.querySelector('.type_status');
        var span            = tdelement.querySelector('.status');
        var data            = {
                                select_id   : ulist.dataset.id,
                                status      : val.value
                              }

        var res     = add_new_item(data, function(return_id) {}); 
        if(val.value == 1){
            span.classList.remove('status_inactive');

            if(!span.classList.contains('status_active')){
                span.classList.add('status_active');
            }

            span.innerHTML  = "Active";
        }else if(val.value == 0){
            span.classList.remove('status_active');

            if(!span.classList.contains('status_inactive')){
                span.classList.add('status_inactive');
            }

            span.innerHTML  = "Inactive";
        }
        ulist.style.display = "none";      

    }

    $(document).on('click', '.table_checkbox', function(){
        id          = $(this).data('id');
        var value   = ($(this).prop('checked') == true) ? 1 : 0 ;
        var data    = {
                        select_id   : id,
                        checkbox    : value
                      }
        add_new_item(data, function(return_id) {}); 

    });

    $(document).on('click', '.switch_input', function(){
        id          = $(this).data('id');
        var value   = ($(this).prop('checked') == true) ? 1 : 0 ;
        var data    = {
                        select_id   : id,
                        lock_value  : value
                      }
        add_new_item(data, function(return_id) {}); 

    });

    $(document).on('click', '.image_upload', function(){
        id = $(this).data('id');
        $('#uploadId').val(id);
        $('.files_open').addClass('active');
        $('.chat_open').removeClass('active');
        $('.log_open').removeClass('active');
        $('.chat_section').hide();
        $('.file_section').show();
        $('.log_section').hide();
        
        file_popup();
        openPopup();
        files();
    })

    $(document).on('click', '.chat__icon', function(){
        id = $(this).data('id');
        $('.chat__field').empty();
        $('.chat_open').addClass('active');
        $('.files_open').removeClass('active');
        $('.log_open').removeClass('active');
        $('.file_section').hide();
        $('.chat_section').show();
        $('.log_section').hide();
        getChatData();
        openPopup();
        chat();
    })

    $(document).on('click', '.chat_open', function(){
        $(this).addClass('active');
        $('.files_open').removeClass('active');
        $('.log_open').removeClass('active');
        $('.file_section').hide();
        $('.chat_section').show();
        $('.log_section').hide();
        $('.chat__field').empty();
        getChatData();
    })
    $(document).on('click', '.files_open', function(){
        $('#uploadId').val(id);
        $(this).addClass('active');
        $('.chat_open').removeClass('active');
        $('.log_open').removeClass('active');
        $('.chat_section').hide();
        $('.file_section').show();
        $('.log_section').hide();
        file_popup();
    })

    $(document).on('click', '.log_open', function(){
        $(this).addClass('active');
        $('.chat_open').removeClass('active');
        $('.files_open').removeClass('active');
        $('.chat_section').hide();
        $('.file_section').hide();
        $('.log_section').show();
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/activity',
            type: 'POST',
            data: {id:id},
            success: function(data) {
                console.log(data);
                var resData = JSON.parse(data);
                console.log(resData);
                log_table.clear().draw();
                // Iterate over the received data and add rows to the DataTable
                $.each(resData, function(index, item) {
                    log_table.row.add([
                        item.time,
                        item.action
                    ]).draw();
                });
            }
        });
    })

    function file_popup(){

        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/get_files',
            type: 'POST',
            data: {id:id},
            success: function(data) {
                console.log(data);
                var resData = JSON.parse(data);

                var myDropzone = Dropzone.forElement("#myDropzone");
                console.log(myDropzone); 
                $('.dz-preview').remove();

                var path = "<?php echo base_url(); ?>assets/uploads/admin/eduviz_file/"
                resData.forEach(function(item) {
                    console.log(item);
                    var image = path+item.file;
                    // Create a mockFile object
                    var mockFile = { name: item.file, size: 0 };

                    // Simulate the addition of a file by emitting Dropzone events
                    myDropzone.emit("addedfile", mockFile);
                    myDropzone.emit("thumbnail", mockFile, image); // Assuming imageURL is the URL of the image
                    myDropzone.emit("complete", mockFile); // Simulate upload completion
                });
            },
            error: function(xhr, status, error) {
                console.error('Error fetching images: ' + error);
            }
        });
    }

    const chatPopup = document.getElementById('chat__popup');
        const closeLearner = document.getElementById('closeLearner');
        const chatt = document.getElementById('chat');
        const file = document.getElementById('files');
        const log = document.getElementById('log');

            const openPopup = () => {
                chatPopup.classList.toggle('open__modal');
                // const chatIcon = document.querySelector('.chat__icon');
                // const dataId = chatIcon.getAttribute('data-id');
               // console.log('dataId:', dataId); 
            }
               closeLearner.addEventListener('click', () => {
               chatPopup.classList.toggle('open__modal');
            })
    const chat = () => {
        file.classList.remove('open');
        file.classList.remove('change');
        file.classList.add('close');
        log.classList.remove('open');
        log.classList.add('close');
        chatt.classList.remove('close');
        chatt.classList.add('open');      
        //console.log("chat");
    }
    const files = () => {
        chatt.classList.remove('open');
        chatt.classList.add('close');
        log.classList.remove('open');
        log.classList.add('close');
        file.classList.remove('close');
        file.classList.remove('change');
        file.classList.add('open');
        // console.log("files");
    }
    const logActivity = () => {
        chatt.classList.remove('open');
        chatt.classList.add('close');
        file.classList.remove('open');
        file.classList.remove('close');
        file.classList.add('change');
        log.classList.remove('close');
        log.classList.add('open');
        // console.log("log");
    }

	function date_icon_clickfunction()
	{
		$('.fa-calendar-alt').on('click', function () {

	    	date_id 	= $(this).closest('.input-container').find('input').attr('id');
	    	id 			= $(this).closest('.input-container').find('input').data('id');
	      	$("#"+date_id).datepicker('show');
	    });
		$('.fa-plus-circle').on('click', function () {
	    	date_id  	= $(this).closest('.input-container').find('input').attr('id');
	    	id 			= $(this).closest('.input-container').find('input').data('id');
	      	$("#"+date_id).datepicker('show');
	    });
	}


	


	$(document).on('click', '.ui-datepicker-current[data-handler="today"]', function () {
	    setToday();
	    $('#'+date_id).datepicker('hide');
	});


	function setToday() {
	    var today = new Date();
	    var dd = String(today.getDate()).padStart(2, '0');
	    var mm = String(today.getMonth() + 1).padStart(2, '0');
	    var yyyy = today.getFullYear();
	    //  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
	  	// var mm = monthNames[today.getMonth()];
	  	// console.log(today.getMonth());
	    today = yyyy + '-' + mm + '-' + dd;
	    $("#"+date_id).val(today);
	    $('#fa'+id+', #cir'+id).hide();
	    var data  	= 	{
							select_id : id,
							date 	  : today	
						}
        add_new_item(data, function(return_id) {}); 
		if (id == '') {
        	var add_val = { id : return_id}
            add_row(add_val);
        }
	    // $('.fa-calendar-alt, .fa-plus-circle').hide();
	}

	function handleSelect2Open() {
	    if (typeof tempSelectedObj === 'undefined') {
	        tempSelectedObj = null;
	    }
	    tempSelectedObj = this;
	    type 	= $(this).attr('id');
	    id 		= $(this).data('id');
	}

	function additem(val)
	{
		// $('.norecordfound').remove();
		var checkbox  		= '<input type="checkbox" class="check_install_type">';
		var datepicker  	= '<div class="input-container"><i class="fas fa-calendar-alt"></i><i class="fas fa-plus-circle"></i><input type="text" class="form-control startdate" name="startdate" id="startdate"  value="" data-id="" autocomplete="off"></div>';
		var student_drop 	= <?php echo json_encode(form_dropdown('students', $students, '','id="student" class="select2 student" data-id=""')); ?>;
		var games_drop 		= <?php echo json_encode(form_dropdown('games', $games, '','id="games" class="select1 game" data-id=""')); ?>;
		var newRowData = [
			                checkbox,
			                datepicker,
			                student_drop,
			                games_drop,
			                '',
			                '',
			                '',
			                '',
			                '',
			                ''
			            ];
        
        table.row.add(newRowData).draw();

        var rowToRemove = $(val).closest('tr');
        table.row(rowToRemove).remove().draw();
        $('.game').select2().on('select2:open', handleSelect2Open);
        $('.student').select2().on('select2:open', handleSelect2Open);
        $("#startdate").datepicker({
			      	changeMonth: true,
			      	changeYear: true,
			      	dateFormat: 'yy-mm-dd', 
			       	showButtonPanel: true,
			       	buttonText: "Today",
			       	monthNames: ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'],
			       	beforeShow: function (input, inst) {
				      // Add a custom button with the 'today-button' class
			       		date_id  		= $(input).attr('id');
			       		id 				= $(input).data('id');
			       		// console.log(id);
				      	var buttonPane 	= $(this).datepicker('widget').find('.ui-datepicker-buttonpane');
				      	var todayButton = $('<button type="button" class="ui-datepicker-current ui-state-default ui-priority-secondary ui-corner-all today-button">Today</button>');
				    }

			    });
        date_icon_clickfunction();
        
	}

    $(document).on('click', '#delete, #duplicate', function(){
        var type    = $(this).attr('id');
        var action  = '';
        var data    =   {
                            id      : select_id,
                            sub_id  : sel_sub_id
                        }

        if (type == 'delete') {
            action  = '<?php echo base_url().'admin/administration/eduviz/delete'; ?>';
            sweetalert1(action, data);
        }else {
            if (select_id.length > 0) {
                action  = '<?php echo base_url().'admin/administration/eduviz/duplicate'; ?>';
                duplicate(action, data);
            }
            if (sel_sub_id.length > 0) {
                action  = '<?php echo base_url().'admin/administration/eduviz/duplicate_sub'; ?>';
                duplicate_sub(action, data);
            }
        }
    });

    function duplicate(action, data){
        $('#options_popup').hide();
        ajax(action, data, '', {
            success: function(data){
                var add_val = {
                    ids : data
                };
                add_row(add_val);
                $('.check_install_type').prop('checked',false);
            }
        });
    }

    function duplicate_sub(action, data){
        $('#options_popup').hide();
        ajax(action, data, '', {
            success: function(data){
                var add_val = {
                    ids : data
                };
                add_sub_row(add_val);
                $('.check_sub_type').prop('checked',false);
            }
        });
    }

    function sweetalert1(action, data){
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to proceed?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes',
            cancelButtonText:'No'
        }).then((result) => {
            if (result.value) {
                toastr.success("Deleting ");
                // console.log(data);
                formsubmit1(action, data);
            }
            
            
        })
    }

    function formsubmit1(action, data){
        $('#options_popup').hide();
        $('.student_data tbody tr').each(function() {
            // Find the checkbox within this row
            var checkbox = $(this).find('input.check_install_type');
            
            if (checkbox.prop('checked')) {
                // $(this).remove();
                var tr  = $(this).closest('tr');
                var row = table.row(tr);
                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                }
                row.remove().draw();
            }
        });
        $('.student_subdata tbody tr').each(function() {
            // Find the checkbox within this row
            var checkbox = $(this).find('input.check_sub_type');
            
            if (checkbox.prop('checked')) {
                $(this).remove();
            }
        });
        ajax(action, data, '', {
            success: function(data){

                toastr.clear();
                toastr.success("Successfully deleted ");
            }
        });
        
    }


    document.addEventListener("DOMContentLoaded", function () {
           
            });
    function sendMessage() {
        const userInput = document.getElementById("userInput").value.trim();

        if (userInput !== "") {
            // Add user's message to the chat with "from" class
            addMessage("from", userInput);

            // Clear user input
            document.getElementById("userInput").value = "";

            // Scroll to the bottom of the chat
            const chatField = document.getElementById("chatField");
            chatField.scrollTop = chatField.scrollHeight;
        }
    }

    function addMessage(sender, content, date) {
        sendChatMessage(content);
    }
    function sendChatMessage(message) {
        const xhr = new XMLHttpRequest();
        const url = '<?php echo base_url(); ?>admin/administration/Eduviz/eduvizchat';
        const data = 'message=' + encodeURIComponent(message)+'&id=' + encodeURIComponent(id);

        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);
                    if (response.chatData) {
                        const chatContent = response.chatData;
                        displayChatContent(chatContent);
                    }
                } else {
                    
                    console.error('Error sending message:', xhr.statusText);
                }
            }
        };

        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send(data);
    }
    function getChatData() {
        const xhr = new XMLHttpRequest();
        const url = '<?php echo base_url(); ?>admin/administration/Eduviz/eduvizchat';
        const data = 'id=' + encodeURIComponent(id);
        xhr.onreadystatechange = function () {
            if (xhr.readyState === 4) {
                if (xhr.status === 200) {
                    const response = JSON.parse(xhr.responseText);

                    if (response.chatData) {
                        const chatContent = response.chatData;
                        displayChatContent(chatContent);
                    }
                } else {
                    console.error('Error fetching chat data:', xhr.statusText);
                }
            }
        };

        xhr.open('POST', url, true);
        xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded');
        xhr.send(data);
    }

    function displayChatContent(chatContent) {
        const chatField = document.getElementById("chatField");
        for (const message of chatContent) {
            if (message.parent_id == '0') {
                const messageDiv = document.createElement("div");
                messageDiv.innerHTML = `
                        <div class="">
                            <div class="from__user">
                                <div class="">
                                    <div class="user_content">
                                        ${message.user}
                                    </div>
                                    <div class="mgs__time">
                                        <span class="mgs__notify"></span>
                                        <i class="fa-regular fa-clock"></i>
                                        <span>${message.time}</span>
                                    </div>
                                </div>
                            </div>
                            <span class="mgs__content">
                                <span class="content">${message.message}</span>
                            </span>
                            <div class="user__action">
                                <div class="user_like">
                                    <svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" id="like" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color">
                                    <path id="primary" d="M7.25,20.12a9.47,9.47,0,0,0,4,.88h4.2a4,4,0,0,0,3.88-3l1.62-6.48A2,2,0,0,0,19,9H16a31.13,31.13,0,0,0,.12-3.77A2.28,2.28,0,0,0,13.82,3h-.05a2.2,2.2,0,0,0-2.15,1.72c-.36,1.5-.74,2.83-1.11,3.92A2,2,0,0,1,8.62,10H7.2" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;">
                                    </path><rect id="secondary" x="3" y="9" width="4" height="12" style="fill: none; stroke: rgb(44, 169, 188); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></rect></svg>
                                    Like
                                </div>
                                <div data-parent="${message.user_id}" data-id="${message.id}" class="reply_message user_like">
                                    <svg width="800px" height="800px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" version="1.1" fill="none" stroke="#000000" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                                        <path d="m14.25 13.25c-.5-6-5.5-7.5-8-7v-3.5l-4.5 5.25 4.5 5.25v-3.5c2.50001-0.5 6.5 0.5 8 3.5z"></path>
                                    </svg>
                                        Reply
                                </div>
                            </div>
                            <div class="Child_msg${message.id} child_msgsss">
                                <div class="child_input${message.id} displaynone d-flex mx-3 mt-3">
                                <input type="text" class="child_message${message.id} form-control" >
                                <button data-parent="${message.user_id}" data-id="${message.id}" class="child_submit btn btn-secondary ml-2">Reply</button>
                                </div>
                            </div>
                        </div> `;
                chatField.appendChild(messageDiv);
            }else{
                $('.child_input'+message.parent_id).remove();
                var child_msg = $('.Child_msg'+message.parent_id);
                console.log(child_msg);
                const messageDiv = document.createElement("div");
                messageDiv.className = 'child__from';
                messageDiv.innerHTML = `
        <div class="child__from">
            ${message.user}
            </div>
            <div class="child__mgs__content">
                <div class="childuser_content">
                    <span class="mgs__content">
                        ${message.user__name}
                        <span class="content">
                            ${message.message}
                        </span>
                    </span>
                </div>
                                                
                <div class="childuser__action">
                    <div class="mgs__time">
                        <i class="fa-regular fa-clock"></i>
                        ${message.time}
                    </div>
                    <div class="user_like">
                       <svg fill="#000000" width="800px" height="800px" viewBox="0 0 24 24" id="like" data-name="Line Color" xmlns="http://www.w3.org/2000/svg" class="icon line-color"><path id="primary" d="M7.25,20.12a9.47,9.47,0,0,0,4,.88h4.2a4,4,0,0,0,3.88-3l1.62-6.48A2,2,0,0,0,19,9H16a31.13,31.13,0,0,0,.12-3.77A2.28,2.28,0,0,0,13.82,3h-.05a2.2,2.2,0,0,0-2.15,1.72c-.36,1.5-.74,2.83-1.11,3.92A2,2,0,0,1,8.62,10H7.2" style="fill: none; stroke: rgb(0, 0, 0); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></path><rect id="secondary" x="3" y="9" width="4" height="12" style="fill: none; stroke: rgb(44, 169, 188); stroke-linecap: round; stroke-linejoin: round; stroke-width: 2;"></rect></svg>
                    </div>
                    <div data-parent="${message.user_id}" data-id="${message.parent_id}" class="reply_message user_reply">
                        <svg width="800px" height="800px" viewBox="0 0 16 16" xmlns="http://www.w3.org/2000/svg" version="1.1" fill="none" stroke="#000000" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5">
                            <path d="m14.25 13.25c-.5-6-5.5-7.5-8-7v-3.5l-4.5 5.25 4.5 5.25v-3.5c2.50001-0.5 6.5 0.5 8 3.5z"></path>
                        </svg>
                    </div>
                </div>    
                <div class="child_input${message.parent_id} displaynone d-flex mx-3 mt-3">
                    <input type="text" class="child_message${message.parent_id} form-control" >
                    <button data-parent="${message.user_id}" data-id="${message.parent_id}" class="child_submit btn btn-secondary ml-2">Reply</button>
                </div>                       
            </div>
        </div>
`;
                child_msg.append(messageDiv);
            }
            
        }
    }

    $(document).on('click', '.reply_message', function(){
        var parent_id   = $(this).data('id');
        var parent_user = $(this).data('parent');
        var hidden      = $('.child_input'+parent_id);
        hidden.removeClass('displaynone');
    })

    $(document).on('click', '.child_submit', function(){
        var parent_id   = $(this).data('id');
        var parent_user = $(this).data('parent');
        var message     = $('.child_message'+parent_id).val();
        $.ajax({
            url: '<?php echo base_url(); ?>admin/administration/eduviz/eduvizchat',
            type: 'POST',
            data: {id:parent_user,parent_id:parent_id,message:message},
            success: function(data) {
                var resData     = JSON.parse(data);
                var chatContent = resData.chatData;
                displayChatContent(chatContent);
            },
            error: function(xhr, status, error) {
                console.error('Error fetching images: ' + error);
            }
        });
    })


	
</script>
