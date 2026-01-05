/*==============================================================*/
/* DBMS name:      MySQL 5.0                                    */
/* Created on:     12/22/2025 1:58:27 PM                        */
/*==============================================================*/


drop table if exists GURU;

drop table if exists JABATAN;

drop table if exists MATA_PELAJARAN;

drop table if exists MELAKSANAKAN;

drop table if exists MENGAJAR;

drop table if exists UNIT_KERJA;

/*==============================================================*/
/* Table: GURU                                                  */
/*==============================================================*/
create table GURU
(
   ID_GURU              int not null,
   ID_JABATAN           int,
   ID_UNIT              int,
   NIP                  varchar(30) not null,
   NAMA                 varchar(65) not null,
   STATUS               varchar(25) not null,
   NO_HP                varchar(20) not null,
   primary key (ID_GURU)
);

/*==============================================================*/
/* Table: JABATAN                                               */
/*==============================================================*/
create table JABATAN
(
   ID_JABATAN           int not null,
   NAMA_JABATAN         varchar(35) not null,
   KETERANGAN           varchar(80) not null,
   STATUS               varchar(25) not null,
   LEVEL                varchar(25) not null,
   primary key (ID_JABATAN)
);

/*==============================================================*/
/* Table: MATA_PELAJARAN                                        */
/*==============================================================*/
create table MATA_PELAJARAN
(
   ID_MAPEL             int not null,
   NAMA_MAPEL           varchar(50),
   JUMLAH_JAM           int,
   STATUS               varchar(25),
   primary key (ID_MAPEL)
);

/*==============================================================*/
/* Table: MELAKSANAKAN                                          */
/*==============================================================*/
create table MELAKSANAKAN
(
   ID_MENGAJAR          int not null,
   ID_GURU              int not null,
   primary key (ID_MENGAJAR, ID_GURU)
);

/*==============================================================*/
/* Table: MENGAJAR                                              */
/*==============================================================*/
create table MENGAJAR
(
   ID_MENGAJAR          int not null,
   ID_MAPEL             int,
   SEMESTER             varchar(15),
   TAHUN_AJARAN         varchar(15),
   primary key (ID_MENGAJAR)
);

/*==============================================================*/
/* Table: UNIT_KERJA                                            */
/*==============================================================*/
create table UNIT_KERJA
(
   ID_UNIT              int not null,
   NAMA_UNIT            varchar(50),
   LOKASI               varchar(50),
   KETERANGAN           varchar(80),
   primary key (ID_UNIT)
);

alter table GURU add constraint FK_MENJABAT foreign key (ID_JABATAN)
      references JABATAN (ID_JABATAN) on delete restrict on update restrict;

alter table GURU add constraint FK_RELATIONSHIP_5 foreign key (ID_UNIT)
      references UNIT_KERJA (ID_UNIT) on delete restrict on update restrict;

alter table MELAKSANAKAN add constraint FK_MELAKSANAKAN foreign key (ID_MENGAJAR)
      references MENGAJAR (ID_MENGAJAR) on delete restrict on update restrict;

alter table MELAKSANAKAN add constraint FK_MELAKSANAKAN2 foreign key (ID_GURU)
      references GURU (ID_GURU) on delete restrict on update restrict;

alter table MENGAJAR add constraint FK_TERDIRI_DARI foreign key (ID_MAPEL)
      references MATA_PELAJARAN (ID_MAPEL) on delete restrict on update restrict;

