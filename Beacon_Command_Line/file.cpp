#include "main.h"
#define NOT_READY "Not implemented yet..."
#define FILE_ERR "Severe error: file error."
void run_setup()
{
     string setup_line;
     FILE *pFile;
     wrap("Running setup:");
     ////GWC Setup:
     pFile = fopen("gwc.dat", "w");
     if (pFile!=NULL)
     { 
       wrap_exact("Run in GWC mode?", 2, 1);
       if (stricmp(capture().c_str(), "yes") == 0) {
          do {
             wrap_exact("Support which network?", 2, 1);
             setup_line = capture() + "\n";
             fputs(setup_line.c_str(), pFile);
             wrap_exact("Add another network?", 2, 1);
          } while(stricmp(capture().c_str(), "yes") == 0);
       }
        fclose(pFile);
     }
     else
     {
         wrap_exact(FILE_ERR, 2, 2);
     }
     ////UHC Setup:
     pFile = fopen("uhc.dat", "w");
     if (pFile!=NULL)
     { 
       wrap_exact("Run in UHC mode?", 2, 1);
       if (stricmp(capture().c_str(), "yes") == 0) {
          fputs("1\n", pFile);
       }
        fclose(pFile);
     }
     else
     {
         wrap_exact(FILE_ERR, 2, 2);
     }
     ////UKHL Setup:
     pFile = fopen("ukhl.dat", "w");
     if (pFile!=NULL)
     { 
       wrap_exact("Run in UKHL mode?", 2, 1);
       if (stricmp(capture().c_str(), "yes") == 0) {
          fputs("1\n", pFile);
       }
       fclose(pFile);
     }
     else
     {
         wrap_exact(FILE_ERR, 2, 2);
     }
     wrap_exact("Setup completed.", 1, 3);
     setup = true;
}
void run_prestart()
{
     if (!setup)
     {
                run_setup();
     }
     wrap("Running engine:");
     wrap_exact(NOT_READY, 2, 2);
}
